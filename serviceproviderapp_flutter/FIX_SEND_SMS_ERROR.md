# 🔧 Fix "StandardMethodCodec.decodeEnvelope" Error

## Error Identified ✅

```
E/flutter (27316): StandardMethodCodec.decodeEnvelope
E/flutter (27316): #2 Telephony.sendSms (package:telephony/telephony.dart:321:5)
```

**Meaning:** SMS sending failed at the native Android level

**Your AndroidManifest.xml:** ✅ Already has all permissions!

```xml
<uses-permission android:name="android.permission.SEND_SMS" />
<uses-permission android:name="android.permission.RECEIVE_SMS" />
<uses-permission android:name="android.permission.READ_SMS" />
<uses-permission android:name="android.permission.READ_PHONE_STATE" />
```

---

## 🎯 Real Cause (Not Permissions)

The error happens during SMS **sending attempt**. Most common reasons:

1. **Device has no SIM card** ← Most likely
2. **SIM card has no credit**
3. **Wrong phone number format**
4. **Telephony package conflict**
5. **Phone doesn't support SEND_SMS**

---

## ✅ Solution: Fix SMS Sending Error Handling

### Step 1: Wrap sendSms in Try-Catch

Your current code:
```dart
telephony.sendSms(
  to: sendNumber,
  message: message,
  statusListener: (status) {
    print('  SMS Status: $status');
  },
);
```

**Should be:**
```dart
try {
  telephony.sendSms(
    to: sendNumber,
    message: message,
    statusListener: (status) {
      print('  SMS Status: $status');
    },
  );
  print('✓ SMS sent successfully to $sendNumber');
} catch (e) {
  print('❌ SMS Error: $e');
  print('Stack trace: $e');
}
```

### Step 2: Add Detailed Error Logging

Update the `_sendAndMarkOtp` method to catch and log errors properly.

---

## 🔍 Diagnostic: Check If SIM Card Issue

### Check 1: Device Settings
On your Android phone:
1. Go to **Settings → About Phone → SIM Card or IMSI**
2. Do you see SIM card info?
   - **Yes:** SIM present
   - **No:** No SIM card ❌

### Check 2: Phone Capability
1. Go to **Settings → Apps → Permissions → SMS**
2. Can you manually send SMS using default SMS app?
   - **Yes:** Phone can send SMS
   - **No:** Phone or SIM issue

### Check 3: SIM Credit
Check your phone's SMS app:
1. Open **Messages**
2. Try sending manual SMS to a number
3. Does it work?
   - **Yes:** SMS capability working
   - **No:** SIM card issue

---

## 🛠️ Quick Fixes

### FIX #1: Rebuild App (Most Common Fix)

```powershell
cd c:\flutter_ojt\serviceproviderapp

# Clean everything
flutter clean

# Get dependencies
flutter pub get

# Rebuild
flutter run
```

This fixes:
- ✅ Stale cache issues
- ✅ Plugin registration problems
- ✅ Telephony package initialization

---

### FIX #2: Check Telephony Version

Your `pubspec.yaml` should have:
```yaml
telephony: ^0.2.0
```

**If using older version:**
```powershell
flutter pub upgrade telephony
```

---

### FIX #3: Handle gracefully if SMS fails

Update `_sendAndMarkOtp` in your `lib/main.dart`:

Change this:
```dart
try {
  telephony.sendSms(
    to: sendNumber,
    message: message,
    statusListener: (status) {
      print('  SMS Status: $status');
    },
  );

  await Future.delayed(const Duration(seconds: 2));
  print('  ✓ SMS queued');
```

To this:
```dart
try {
  final result = await telephony.sendSms(
    to: sendNumber,
    message: message,
    statusListener: (status) {
      print('📱 SMS Status: $status');
    },
  );
  print('✓ SMS sent - Result: $result');

  await Future.delayed(const Duration(seconds: 2));
  print('  ✓ SMS queued');
  
} on PlatformException catch (e) {
  print('❌ Platform Error: ${e.code}');
  print('❌ Message: ${e.message}');
  Fluttertoast.showToast(
    msg: "SMS Error: ${e.message}",
    backgroundColor: Colors.orange,
  );
  return;
```

---

## 📋 Complete Step-by-Step Fix

### Step 1: Clean & Rebuild
```powershell
cd c:\flutter_ojt\serviceproviderapp
flutter clean
flutter pub get
flutter run
```

### Step 2: Check on Phone
After app loads:
- [ ] Permission shows: ✅ GRANTED
- [ ] Poll count incrementing
- [ ] No red errors visible

### Step 3: Check Device
- [ ] SIM card present
- [ ] Mobile signal (check bars)
- [ ] Airplane mode OFF
- [ ] Can send SMS manually? YES

### Step 4: Test OTP Generation
Generate OTP in Postman:
```
POST smsForOtp.php
action=send_otp
mobileNumber=09761231934
```

### Step 5: Watch Logs
Keep `flutter logs` open:
```powershell
flutter logs
```

After generating OTP, look for:
- ✅ "✓ SMS sent - Result: ..."
- ❌ "Platform Error: ..."

---

## 🔑 Key Points

| Check | Expected | Your Case |
|-------|----------|-----------|
| AndroidManifest | ✅ Has permissions | ✅ Yes |
| SIM Card | ✅ Present | ❓ Check |
| Signal | ✅ Active | ❓ Check |
| SMS Capability | ✅ Can send manual SMS | ❓ Check |
| Flutter Clean | ✅ Done | Do this |
| Error Handling | ✅ Try-catch | Update code |

---

## 🎯 Most Likely Issue

Based on your error, most likely:

**The device doesn't have SMS capability** (No SIM or no credit)

**Check:**
1. Does your phone have SIM card inserted?
2. Can you send SMS manually from phone?
3. Does SIM have messaging credit?

**If NO to any:**
- Get SIM card
- Add SMS credit
- Use different phone

**If YES to all:**
- Rebuild app with `flutter clean`
- Run logs and see exact error message
- Share the error message with me

---

## 📱 Alternative: Test Without Real SMS

If you don't have SMS capability:

### Use Emulator with Mock SMS
Instead of real device, you can:
1. Use Android emulator
2. Simulate SMS messages
3. Test receiving logic

**But for OTP system to work:**
- Need real SIM card
- Need real phone number
- Need actual SMS capability

---

## 🚀 Next Actions

1. **Check if SIM present:** Look in phone settings
2. **Verify SMS works:** Send manual SMS
3. **Rebuild app:** Run `flutter clean && flutter run`
4. **Test again:** Generate OTP in Postman
5. **Check logs:** Copy exact error message from `flutter logs`
6. **Tell me:** What error message you see now?

---

## 💡 Debugging Output You'll See

### If it works:
```
✓ SMS sent - Result: true
✓ SMS queued
Mark response: {"status":"success"}
✅ Toast: Naipadala ang OTP...
```

### If SIM problem:
```
Platform Error: PlatformException(sendSms, ...)
❌ Platform Error: UNAVAILABLE
❌ Message: SMS service unavailable
```

### If network problem:
```
❌ Platform Error: NETWORK_ERROR
❌ Message: Network unreachable
```

---

## ✅ Summary

Your permissions are correct ✅  
The error is from **SMS sending failure** on device level

**Most likely:** Device lacks SMS capability (no SIM)

**Fix:**
1. Verify phone has active SIM card
2. Test manual SMS sending
3. Rebuild app: `flutter clean && flutter run`
4. Share error message from `flutter logs`

Let me know what error you see in logs after rebuilding!

