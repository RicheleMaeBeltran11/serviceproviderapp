# 📮 Updated Postman Testing Guide (Working API)

## ✅ Fixed API Structure

Your API now uses the **action parameter** approach with proper mobile number normalization.

---

## 🧪 Testing in Postman

### TEST 1: Generate OTP (send_otp)

**Method:** POST  
**URL:** `http://192.168.43.156/serviceproviderapp/smsForOtp.php`

**Body (form-data):**
```
action          = send_otp
mobileNumber    = 09761231934  OR  639761231934  (both work)
```

**Expected Response (Success):**
```json
{
  "status": "success",
  "message": "OTP queued for sending via Android app",
  "otp": "654321"
}
```

**What happens:**
- Generates 6-digit OTP
- Normalizes phone number (09... → 63...)
- Checks if user exists
- Inserts into both smsforotp (status=0) and forsendingotp (status=pending)
- Returns OTP for your records

---

### TEST 2: Check Pending OTPs (forSendingOtp.php)

**Method:** GET  
**URL:** `http://192.168.43.156/serviceproviderapp/forSendingOtp.php`

**Body:** None (GET request)

**Expected Response:**
```json
[
  {
    "id": "6",
    "mobileNumber": "639761231934",
    "smsString": "Your OTP for password reset is: 654321. Valid for 10 minutes. One time use.",
    "status": "pending"
  }
]
```

**What it does:**
- Returns all pending OTPs (status=pending)
- Flutter app polls this every 5 seconds
- When Flutter finds results, it sends SMS

---

### TEST 3: Mark as Sent (markSent.php)

**Method:** POST  
**URL:** `http://192.168.43.156/serviceproviderapp/markSent.php`

**Body (form-data):**
```
id          = 6           (from TEST 2)
otpNumber   = 654321      (from TEST 1)
```

**Expected Response:**
```json
{
  "status": "success",
  "message": "Marked as sent"
}
```

**What it does:**
- Updates smsforotp status from 0 → 1
- Updates forsendingotp status from pending → 1
- Simulates SMS being sent (if Flutter app isn't running)

---

### TEST 4: Reset Password (changepassword)

**Method:** POST  
**URL:** `http://192.168.43.156/serviceproviderapp/smsForOtp.php`

**Body (form-data):**
```
action          = changepassword
mobileNumber    = 09761231934      (or 639761231934)
otp             = 654321           (from TEST 1)
newpassword     = MyNewPassword123
```

**Expected Response (Success):**
```json
{
  "status": "success",
  "message": "Password changed successfully"
}
```

**What happens:**
- Validates OTP exists and status=0
- Hashes new password
- Updates useraccounts.passwd
- Marks OTP as used (status=1)

---

## 🔄 Complete Workflow

Follow this sequence:

### Step 1: Generate OTP
```
POST smsForOtp.php
action: send_otp
mobileNumber: 09761231934
```
✅ You get: OTP 654321

### Step 2: Wait 5 seconds
(Flutter app detects and sends SMS)

### Step 3: Check Pending
```
GET forSendingOtp.php
```
✅ See status: pending

### Step 4: Mark as Sent (if Flutter not running)
```
POST markSent.php
id: 6
otpNumber: 654321
```
✅ Status changes to 1

### Step 5: Reset Password
```
POST smsForOtp.php
action: changepassword
mobileNumber: 09761231934
otp: 654321
newpassword: MyNewPassword123
```
✅ Password changed! Login now works

---

## 📝 Mobile Number Formats Accepted

All these work the same:
```
09761231934          ← 11 digits starting with 0
639761231934         ← 12 digits starting with 63
09 7612 31934        ← With spaces (stripped)
09-7612-31934        ← With dashes (stripped)
+639761231934        ← With + (stripped to 63...)
```

They all normalize to: **639761231934**

---

## 🆘 Common Errors & Solutions

### Error: "User not found"
**Problem:** Phone number doesn't exist in database  
**Solution:**
- Check useraccounts table has this phone
- Example existing account: 09761231934
- Or add a new user first

### Error: "Invalid mobile format"
**Problem:** Phone number is incorrectly formatted  
**Solution:**
- Use 11-digit (09761231934) OR 12-digit (639761231934)
- No special characters except dashes/spaces (auto-stripped)

### Error: "Invalid or expired OTP"
**Problem:** OTP doesn't match or status ≠ 0  
**Solution:**
- Copy exact OTP from TEST 1 response
- Use within 10 minutes
- Only use if status=0 (not sent yet)
- Don't run TEST 3 (mark sent) before trying to reset

### Response empty or timeout
**Problem:** Server not responding  
**Solution:**
- Check server is running: `ping 192.168.43.156`
- Check connectdb.php credentials match
- Check no syntax errors in files

---

## 🎯 Database Changes After Each Test

### After TEST 1 (Generate OTP):
```sql
-- smsforotp table:
SELECT * FROM smsforotp WHERE mobileNumber='639761231934' ORDER BY id DESC LIMIT 1;
-- Result: status=0 (pending)

-- forsendingotp table:
SELECT * FROM forsendingotp WHERE status='pending' ORDER BY id DESC LIMIT 1;
-- Result: status=pending
```

### After TEST 3 (Mark Sent) or Flutter sends:
```sql
-- Both status should be 1:
UPDATE smsforotp SET status=1 WHERE otpNumber='654321';
UPDATE forsendingotp SET status=1 WHERE id=6;
```

### After TEST 4 (Reset Password):
```sql
-- Password changed:
SELECT passwd FROM useraccounts WHERE mobileNumber='639761231934';
-- Result: Different hash

-- OTP changed to used:
SELECT status FROM smsforotp WHERE otpNumber='654321';
-- Result: status=1 (used)
```

---

## ✅ Postman Collection Summary

| Test # | Endpoint | Method | Action | Body |
|--------|----------|--------|--------|------|
| 1 | smsForOtp.php | POST | send_otp | mobileNumber |
| 2 | forSendingOtp.php | GET | - | None |
| 3 | markSent.php | POST | - | id, otpNumber |
| 4 | smsForOtp.php | POST | changepassword | mobileNumber, otp, newpassword |

---

## 🔑 Test Phone Numbers in Database

```
09761231934  (Brandon)
09153953621  (Richelle)
```

Use any of these for testing.

---

## 🚀 Alternative: One-Endpoint Approach

Both generate and reset use **smsForOtp.php** with different actions:

```
Generate:  action=send_otp
Reset:     action=changepassword
```

**Advantages:**
- Simple endpoint
- Easy to manage
- Works for both flows

---

## 📊 Visual API Flow

```
┌──────────────────────────────────────────┐
│ TEST 1: POST smsForOtp.php               │
│ action=send_otp                          │
│ → OTP generated & stored                 │
│ → status=0 in smsforotp                  │
│ → status=pending in forsendingotp        │
└──────────────────────────────────────────┘
                    ↓
┌──────────────────────────────────────────┐
│ TEST 2: GET forSendingOtp.php            │
│ → View pending OTPs (status=pending)     │
│ → Flutter polls this every 5 seconds     │
└──────────────────────────────────────────┘
                    ↓
        (Flutter app sends SMS)
                    ↓
┌──────────────────────────────────────────┐
│ TEST 3: POST markSent.php                │
│ → Update status from pending → 1         │
│ → Confirms SMS sent                      │
└──────────────────────────────────────────┘
                    ↓
        (User receives SMS & enters OTP)
                    ↓
┌──────────────────────────────────────────┐
│ TEST 4: POST smsForOtp.php               │
│ action=changepassword                    │
│ → Verify OTP matches phone               │
│ → Update password                        │
│ → Mark OTP as used (status=1)            │
└──────────────────────────────────────────┘
```

---

## ✨ Summary

✅ **All 4 tests now use the correct, tested API**  
✅ **Mobile number auto-normalizes**  
✅ **Works with your existing database schema**  
✅ **Same code as your xampp server**  

**Ready to test? Start with TEST 1!** 🚀
