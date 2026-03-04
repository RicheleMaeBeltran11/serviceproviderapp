# 📮 Postman Testing Guide for OTP Gateway

## What is Postman?
Postman is an API testing tool that lets you test backend endpoints without needing a UI. Perfect for testing PHP endpoints.

---

## Setup (Do Once)

### 1. Download Postman
- Go to: https://www.postman.com/downloads/
- Download and install (free version)
- Open Postman

### 2. Create a Workspace
1. Click "Create Workspace" 
2. Name: `OTP Gateway Testing`
3. Click "Create"

### 3. Create a Collection
1. Click "Create" → "Collection"
2. Name: `OTP Endpoints`
3. Click "Create"

---

## 🧪 Testing Each Endpoint

### TEST 1: Generate OTP (smsForOtp.php)

**Step 1: Create Request**
1. In collection "OTP Endpoints", click "Add request"
2. Name: `1. Generate OTP`
3. Change method from GET to **POST**

**Step 2: Enter URL**
```
http://192.168.43.156/serviceproviderapp/smsForOtp.php
```

**Step 3: Add Body Parameters**
1. Click "Body" tab
2. Select "form-data"
3. Add these key-value pairs:

| Key | Value |
|-----|-------|
| phone | 639153953621 |

**Step 4: Send Request**
Click "Send" button

**Expected Response (Success):**
```json
{
  "success": true,
  "id": 5,
  "otp": "412556"
}
```

**💾 Save the OTP number** - you'll need it for TEST 4!

**What it does:**
- ✅ Generates random 6-digit OTP
- ✅ Stores in database (forsendingotp table)
- ✅ Returns OTP number
- ✅ Status set to 0 (pending)

---

### TEST 2: Check Pending OTPs (forSendingOtp.php)

**Step 1: Create Request**
1. Click "Add request"
2. Name: `2. Check Pending OTPs`
3. Method: **GET** (not POST)

**Step 2: Enter URL**
```
http://192.168.43.156/serviceproviderapp/forSendingOtp.php
```

**Step 3: Send Request**
Click "Send" button

**Expected Response:**
```json
[
  {
    "id": "5",
    "mobileNumber": "639153953621",
    "smsString": "Your OTP for password reset is: 412556. Valid for 10 minutes. One time use.",
    "otpNumber": "412556",
    "status": 0
  }
]
```

**What it does:**
- ✅ Lists all pending OTPs
- ✅ Flutter app polls this every 5 seconds
- ✅ When status=0, app knows to send SMS

---

### TEST 3: Mark OTP as Sent (markSent.php)

**Step 1: Create Request**
1. Click "Add request"
2. Name: `3. Mark OTP as Sent`
3. Method: **POST**

**Step 2: Enter URL**
```
http://192.168.43.156/serviceproviderapp/markSent.php
```

**Step 3: Add Body Parameters**
1. Click "Body" → "form-data"
2. Add:

| Key | Value |
|-----|-------|
| id | 5 |
| otpNumber | 412556 |

**Step 4: Send Request**
Click "Send" button

**Expected Response:**
```json
{
  "success": true
}
```

**What it does:**
- ✅ Marks OTP as sent in database
- ✅ Changes status from 0 → 1
- ✅ Confirms SMS has been sent
- ✅ (Normally done by Flutter app automatically)

---

### TEST 4: Reset Password with OTP (resetPassword.php)

**Step 1: Create Request**
1. Click "Add request"
2. Name: `4. Reset Password`
3. Method: **POST**

**Step 2: Enter URL**
```
http://192.168.43.156/serviceproviderapp/resetPassword.php
```

**Step 3: Add Body Parameters**
1. Click "Body" → "form-data"
2. Add these:

| Key | Value |
|-----|-------|
| phone | 639153953621 |
| otp | 412556 |
| newPassword | NewPassword123 |

**Use the OTP from TEST 1!**

**Step 4: Send Request**
Click "Send" button

**Expected Response (Success):**
```json
{
  "success": true,
  "message": "Password reset successfully! You can now login with your new password."
}
```

**What it does:**
- ✅ Validates OTP is correct
- ✅ Checks OTP not expired (10 minutes)
- ✅ Updates user password in database
- ✅ Marks OTP as used (status=2)

---

## 🔄 Complete Workflow in Postman

Follow this sequence to test everything:

### Sequence 1: Full OTP Flow

**1. Send TEST 1: Generate OTP**
```
Result: OTP = 412556 ✅
```

**2. Wait 5 seconds** (for Flutter app to send)

**3. Send TEST 2: Check Pending OTPs**
```
Result: status = 0 (pending) ✅
```

**4. Send TEST 3: Mark as Sent**
```
Result: success = true ✅
```

**5. Send TEST 2 again: Check Pending**
```
Result: status = 1 (sent) ✅
```

**6. Send TEST 4: Reset Password**
```
Result: Password changed ✅
```

---

## 📊 Visual Workflow in Postman

```
┌─────────────────────────────────────┐
│ Step 1: Generate OTP                │
│ POST smsForOtp.php                  │
│ Phone: 639153953621                 │
│ → Returns: OTP 412556               │
└─────────────────────────────────────┘
                 ↓
┌─────────────────────────────────────┐
│ Step 2: Check Pending               │
│ GET forSendingOtp.php               │
│ → Shows status: 0 (pending)         │
└─────────────────────────────────────┘
                 ↓
        (Wait 5 seconds for 
         Flutter app to send)
                 ↓
┌─────────────────────────────────────┐
│ Step 3: Mark as Sent                │
│ POST markSent.php                   │
│ ID: 5, OTP: 412556                  │
│ → Returns: success = true           │
└─────────────────────────────────────┘
                 ↓
┌─────────────────────────────────────┐
│ Step 4: Verify Status Changed       │
│ GET forSendingOtp.php               │
│ → Shows status: 1 (sent)            │
└─────────────────────────────────────┘
                 ↓
┌─────────────────────────────────────┐
│ Step 5: Reset Password              │
│ POST resetPassword.php              │
│ Phone: 639153953621                 │
│ OTP: 412556                         │
│ New Password: NewPassword123        │
│ → Password changed ✅               │
└─────────────────────────────────────┘
```

---

## 🆘 Common Errors & Solutions

### Error 1: "405 Method Not Allowed"
**Problem:** Using GET instead of POST  
**Solution:**
- Check endpoint needs POST (most do)
- Click method dropdown, select POST

### Error 2: "Invalid or expired OTP"
**Problem:** OTP is wrong or expired  
**Solution:**
- Make sure you copy the exact OTP from TEST 1
- OTPs expire after 10 minutes
- If expired, run TEST 1 again to generate new OTP

### Error 3: "User not found with this phone number"
**Problem:** Phone number doesn't exist in database  
**Solution:**
- Make sure you use: `639153953621` (existing user)
- Or add a new user to database first

### Error 4: "Connection refused" / "Cannot reach"
**Problem:** Server not running  
**Solution:**
- Check server IP: `ping 192.168.43.156`
- Make sure PHP server is running
- Check no firewall blocking

### Error 5: "OTP expired (valid for 10 minutes)"
**Problem:** You waited too long between TEST 1 and TEST 4  
**Solution:**
- Generate new OTP (run TEST 1 again)
- Complete TEST 4 within 10 minutes

---

## 📝 Postman Tips & Tricks

### Tip 1: Save Responses
Click "Save Response" to save the response for reference

### Tip 2: Use Variables (Advanced)
Save OTP in a variable so you don't have to copy-paste:

**In TEST 1 response:**
```
Set variable after receiving response
Tests → Add script:
var jsonData = pm.response.json();
pm.environment.set("otp", jsonData.otp);
pm.environment.set("id", jsonData.id);
```

**In TEST 4:**
Use: `{{otp}}` and `{{id}}` instead of hardcoding

### Tip 3: Organize Requests in Folders
Right-click collection → Add folder → "Sending OTP" → Move requests here

### Tip 4: Export Collection
File → Export → Share with team

---

## 🔍 Test Different Scenarios

### Scenario 1: Test with Different Phone Numbers
1. Change phone in TEST 1 to: `639123456789`
2. Run TEST 1 → Get new OTP
3. Run TEST 4 with this new phone and OTP
4. ✅ Should work for any phone number

### Scenario 2: Test Invalid OTP
1. Run TEST 1 → Get OTP (e.g., 412556)
2. In TEST 4, use wrong OTP: `999999`
3. Run TEST 4
4. ✅ Expected: "Invalid OTP" error

### Scenario 3: Test Expired OTP
1. Run TEST 1 → Get OTP
2. Wait 11 minutes
3. Run TEST 4
4. ✅ Expected: "OTP expired" error

### Scenario 4: Test Too Early (Before Flutter Sends)
1. Run TEST 1 → Get OTP
2. Run TEST 4 immediately (before Flutter sends)
3. ✅ Expected: Status should allow (depends on implementation)

---

## 📊 Database Verification

After running tests, verify in phpMyAdmin:

**Check OTP was created:**
```sql
SELECT * FROM forsendingotp WHERE mobileNumber='639153953621' ORDER BY id DESC LIMIT 1;
```
Expected: `status = 1` (sent)

**Check Password was updated:**
```sql
SELECT * FROM useraccounts WHERE mobileNumber='639153953621';
```
Expected: `passwd` field changed (different hash)

**Check OTP marked as used:**
```sql
SELECT * FROM smsforotp WHERE mobileNumber='639153953621' ORDER BY id DESC LIMIT 1;
```
Expected: `status = 2` (used)

---

## ✅ Complete Testing Checklist

- [ ] TEST 1: Generate OTP - got response with OTP
- [ ] TEST 2: Check Pending - shows status 0
- [ ] TEST 3: Mark as Sent - success true
- [ ] TEST 4: Reset Password - password changed
- [ ] Database verified - records updated
- [ ] Can login with new password

---

## 🎯 Quick Commands for Postman

| Action | Steps |
|--------|-------|
| **Create new request** | Click "Add request" |
| **Change method** | Click method dropdown (GET/POST) |
| **Add body params** | Body → form-data → Add key-value |
| **Send request** | Click blue "Send" button |
| **View response** | Check "Body" section below |
| **Check status** | Look for 200 (success) or error code |

---

## 🚀 Alternative: cURL Commands

If you prefer terminal instead of Postman:

**Generate OTP:**
```bash
curl -X POST http://192.168.43.156/serviceproviderapp/smsForOtp.php \
  -d "phone=639153953621"
```

**Check Pending:**
```bash
curl http://192.168.43.156/serviceproviderapp/forSendingOtp.php
```

**Mark Sent:**
```bash
curl -X POST http://192.168.43.156/serviceproviderapp/markSent.php \
  -d "id=5&otpNumber=412556"
```

**Reset Password:**
```bash
curl -X POST http://192.168.43.156/serviceproviderapp/resetPassword.php \
  -d "phone=639153953621&otp=412556&newPassword=NewPassword123"
```

---

## 📞 Summary

**Postman lets you:**
- ✅ Test each PHP endpoint individually
- ✅ See exact responses
- ✅ Verify database changes
- ✅ Test error scenarios
- ✅ Automate workflows

**Three ways to test:**
1. **Postman GUI** (easiest, visual)
2. **testOtpGateway.html** (browser, user-friendly)
3. **cURL commands** (terminal, quick)

Choose whichever you prefer! 🎉
