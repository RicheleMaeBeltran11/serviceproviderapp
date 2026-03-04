# 📱 Complete OTP Gateway Setup Guide

## Overview
This guide walks you through setting up and testing the SMS OTP gateway system on your physical Android device.

---

## ✅ Prerequisites

Before starting, ensure you have:
- ✓ Android phone with active SIM card
- ✓ Windows PC with Flutter installed
- ✓ Laravel/PHP server running (192.168.43.156)
- ✓ MySQL database with tables imported
- ✓ USB cable to connect Android device

---

## 🔧 PART 1: Setup (Do Once)

### Step 1.1: Import Database
1. Open phpMyAdmin
2. Create new database: `serviceproviderapp`
3. Import the SQL file:
   - Go to Import tab
   - Select `serviceproviderapp.sql`
   - Click Import
4. Verify 3 tables exist:
   - `forsendingotp` (queue of pending OTPs)
   - `smsforotp` (OTP records)
   - `useraccounts` (user login data)

### Step 1.2: Check PHP Files Exist
Verify these files are in your PHP server directory:
```
✓ smsForOtp.php       (generates OTP)
✓ forSendingOtp.php   (polling endpoint)
✓ markSent.php        (marks OTP as sent)
✓ resetPassword.php   (validates OTP & resets password)
✓ connectdb.php       (database connection)
✓ testOtpGateway.html (test interface)
```

### Step 1.3: Enable Phone Developer Mode
On Android phone:
1. Go to **Settings → About Phone**
2. Tap **Build Number** 7 times
3. Go back to **Settings → Developer Options**
4. Enable **USB Debugging**
5. Connect phone to PC with USB cable
6. Tap **Allow** when prompted on phone

### Step 1.4: Update IP Address (If Needed)
If your server IP is NOT `192.168.43.156`, update:

**In Flutter app** (`lib/main.dart`):
```dart
static const String baseUrl = 'http://YOUR_IP/serviceproviderapp/';
```

**In test page** (`testOtpGateway.html`):
```javascript
const API = 'http://YOUR_IP/serviceproviderapp/';
```

---

## 🚀 PART 2: Run Flutter App on Device

### Step 2.1: Open Terminal
```powershell
cd c:\flutter_ojt\serviceproviderapp
```

### Step 2.2: Check Connected Device
```powershell
flutter devices
```
You should see:
```
Android (mobile) • emulator-5554 • android-x86 • Android 13
```

### Step 2.3: Install & Run App
```powershell
flutter run
```

**Wait for:**
- App to compile
- App to install on phone
- App to launch

### Step 2.4: Grant SMS Permission
When app opens on phone:
1. You'll see: "SMS Permission Required"
2. Tap the button to grant permission
3. Confirm in system dialog
4. App should show: ✅ "Gateway Active"

---

## 📋 PART 3: Test OTP Sending (Step by Step)

### Test Setup
You'll use two screens:
- **Screen 1:** Phone (running Flutter app)
- **Screen 2:** PC Browser (test page)

### TEST 1: Simple OTP Generation

**On PC:**
1. Open browser: `http://192.168.43.156/testOtpGateway.html`
2. Look for: **Section 1 - Request OTP**
3. Phone field shows: `639153953621`
4. Click button: **"Generate & Send OTP"**

**What happens:**
```
✓ Backend generates random 6-digit OTP (e.g., 412556)
✓ Stores in database as PENDING
✓ Returns message: "OTP Generated: 412556"
✓ Writes to testOtpGateway.html result box
```

**Save this OTP** - you'll need it later!

---

### TEST 2: Flutter App Detects OTP

**On Phone:**
1. Look at Flutter app (should be running)
2. App should show:
   - Poll count incrementing (1, 2, 3...)
   - Status: "Walang pending OTP" → changes to "Na-proseso ang 1 OTP"
3. You'll see a green toast: **"Naipadala ang OTP sa 639153953621"**

**Time:** Should happen within 5 seconds of clicking "Generate & Send OTP"

**If NOT happening:**
- Check SMS permission is granted (green check)
- Check network connection
- Check IP address is correct
- Check PHP logs for errors

---

### TEST 3: Check SMS Was Sent

**On PC:**
1. Still in testOtpGateway.html
2. Go to **Section 2 - Check Pending OTPs**
3. Click: **"Check Pending OTPs"**

**Expected result:**
```json
[
  {
    "id": "5",
    "mobileNumber": "639153953621",
    "smsString": "Your OTP for password reset is: 412556...",
    "status": "1"
  }
]
```

**Important:** `status: "1"` means SENT ✓

---

### TEST 4: Receive SMS on Physical Phone

**On Phone (real phone or another phone):**
1. Send an SMS to phone number with SIM card
2. You should receive real SMS messages
3. **If app received SMS**, you'll see:
   - Blue toast: "SMS received from +63..."
   - New card in app: "From: +63..." with message content

**Note:** This tests the receiving capability (optional)

---

## 🔐 PART 4: Reset Password with OTP

### Step 4.1: Getting Ready

You now have:
- ✓ OTP number (e.g., 412556) from TEST 1
- ✓ Phone number (639153953621)
- ✓ Verification that Flask sent it

### Step 4.2: Reset Password

**On PC - testOtpGateway.html:**

Go to **Section 4 - Reset Password (Verify OTP)**

Fill in:
```
Phone:        639153953621
OTP:          412556    (the one from TEST 1)
New Password: MyNewPass123
```

Click: **"Reset Password"**

**Expected result:**
```
✅ Password reset successfully! You can now login with your new password.
```

**What happened in database:**
```
useraccounts TABLE:
- passwd column updated with new hashed password
- Can now login with: phone=639153953621, password=MyNewPass123

smsforotp TABLE:
- status changed from 1 (sent) to 2 (used)
```

---

## 🧪 COMPLETE END-TO-END TEST

Follow this sequence to test everything:

### Timeline:

| Time | Action | Location | Expected Result |
|------|--------|----------|-----------------|
| 0:00 | Click "Generate & Send OTP" | PC Browser | OTP Generated |
| 0:05 | Check Flutter app | Phone | Poll count increased, green toast |
| 0:10 | Click "Check Pending" | PC Browser | Shows status=1 (sent) |
| 0:15 | Receive SMS | Real Phone | "Your OTP is: 412556" |
| 0:20 | Enter OTP + Password | PC Browser | "Reset successful" |
| 1:00 | Try to login | Any device | Login with new password works ✓ |

---

## 🛠️ Troubleshooting

### Problem 1: Flutter App Shows Red "Permission Denied"
**Solution:**
1. Go to **Settings → Apps → ServiceProviderApp**
2. Tap **Permissions → SMS**
3. Select **Allow**
4. Restart app

### Problem 2: Poll Count Not Increasing
**Solution:**
1. Check internet connection
2. Ping server: `ping 192.168.43.156`
3. Check IP address in `lib/main.dart`
4. Restart flutter app with: `flutter run`

### Problem 3: "Error sa pagkuha" in Flutter App
**Solution:**
1. Check server is running
2. Check no firewall blocking port 80
3. Verify database has OTP records
4. Check `forSendingOtp.php` has no syntax errors

### Problem 4: "Invalid OTP" When Resetting Password
**Solution:**
1. Copy OTP exactly from SMS (no spaces)
2. OTP must be used within 10 minutes
3. Check phone number matches exactly
4. Verify OTP wasn't already used (status!=2)

### Problem 5: "User not found" Error
**Solution:**
1. Verify phone number exists in database
2. Check: `SELECT * FROM useraccounts WHERE mobileNumber='639153953621'`
3. If missing, insert test user:
```sql
INSERT INTO useraccounts (eMail, mobileNumber, passwd, status) 
VALUES ('test@gmail.com', '639153953621', '$2y$10$...hashedpassword...', 'active');
```

---

## 📊 Database Status Codes

When debugging, understand these status codes:

### forsendingotp table:
```
status = 0: PENDING (waiting to be sent)
status = 1: SENT (successfully sent by app)
```

### smsforotp table:
```
status = 0: PENDING (not used yet)
status = 1: SENT (sent but not verified)
status = 2: USED (verified and password reset complete)
```

---

## 🎯 Success Indicators

✅ **Working correctly when:**
1. Flutter app polls every 5 seconds (poll count increasing)
2. OTP appears in database within 5 seconds
3. Status changes from 0 → 1 automatically
4. Phone receives SMS message
5. OTP verification works with correct OTP
6. Password can be reset
7. New password works for login

---

## 📞 Testing with Real User

### Using existing user:
```
Email: richellebeltran7@gmail.com
Phone: 639153953621
Old Password: (currently hashed in DB)
New Password: SetNewPasswordHere
```

### To reset:
1. Request OTP for: 639153953621
2. Receive SMS with OTP
3. Use testOtpGateway.html to reset with new password
4. Login works with new password

---

## 🚨 Important Notes

- **OTP Valid for:** 10 minutes (set in smsForOtp.php)
- **OTP Format:** 6 digits (0-999999)
- **Flutter Polling:** Every 5 seconds
- **SMS Requires:** Active SIM card with credits
- **Database:** Reset with fresh SQL if needed
- **IP Address:** Must be same on all devices

---

## ✨ Next Steps After Testing

1. ✅ Test on physical device (this guide)
2. 🎨 Improve UI/UX
3. 🔒 Add more security (rate limiting, IP blocking)
4. 📊 Add logging system
5. 🌐 Deploy to production server
6. 📱 Create login page in Flutter app

---

## 📝 Keep Notes of:

- [ ] OTP generated: ___________
- [ ] Time it took to be sent: ___________
- [ ] Password reset successful: ___________
- [ ] Login with new password works: ___________

**Good luck! 🎉**
