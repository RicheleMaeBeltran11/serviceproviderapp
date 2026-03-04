package com.example.serviceproviderapp

import android.app.PendingIntent
import android.content.Context
import android.content.Intent
import android.telephony.SmsManager
import androidx.annotation.NonNull
import io.flutter.embedding.android.FlutterActivity
import io.flutter.embedding.engine.FlutterEngine
import io.flutter.plugin.common.MethodChannel

class MainActivity: FlutterActivity() {
    private val CHANNEL = "com.example.serviceproviderapp/sms"

    override fun configureFlutterEngine(@NonNull flutterEngine: FlutterEngine) {
        super.configureFlutterEngine(flutterEngine)
        
        MethodChannel(flutterEngine.dartExecutor.binaryMessenger, CHANNEL)
            .setMethodCallHandler { call, result ->
                when (call.method) {
                    "sendSms" -> {
                        val phoneNumber = call.argument<String>("phoneNumber")
                        val message = call.argument<String>("message")
                        
                        if (phoneNumber != null && message != null) {
                            try {
                                sendSmsNative(phoneNumber, message)
                                result.success("SMS sent successfully")
                            } catch (e: Exception) {
                                result.error("SMS_ERROR", e.message, null)
                            }
                        } else {
                            result.error("INVALID_ARGS", "Phone number or message is null", null)
                        }
                    }
                    else -> result.notImplemented()
                }
            }
    }

    private fun sendSmsNative(phoneNumber: String, message: String) {
        val context: Context = this
        val smsManager: SmsManager = context.getSystemService(SmsManager::class.java)
        
        // Split message if longer than 160 characters
        val parts = smsManager.divideMessage(message)
        val sentIntents = ArrayList<PendingIntent>()
        
        for (i in parts.indices) {
            val sentIntent = PendingIntent.getBroadcast(
                context,
                i,
                Intent("SMS_SENT_$i"),
                PendingIntent.FLAG_UPDATE_CURRENT or PendingIntent.FLAG_IMMUTABLE
            )
            sentIntents.add(sentIntent)
        }
        
        // Send SMS using Android's default SmsManager
        smsManager.sendMultipartTextMessage(
            phoneNumber,
            null,
            parts,
            sentIntents,
            null
        )
        
        System.err.println("✅ Native Android SmsManager sent SMS to $phoneNumber")
    }
}
