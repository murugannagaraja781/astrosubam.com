package com.astrosubam.astrosubam_app

import android.content.Intent
import android.graphics.Color
import android.net.Uri
import android.os.Build
import android.os.Bundle
import android.os.IBinder
import android.view.WindowManager
import androidx.core.content.ContextCompat
import io.flutter.embedding.android.FlutterActivity
import io.flutter.embedding.engine.FlutterEngine
import io.flutter.plugin.common.MethodChannel

class MainActivity : FlutterActivity() {
    private val callChannel = "com.astrosubam.app/call_fg_service"
    private val reqRazorpayCheckout = 9042
    private var pendingPaymentResult: MethodChannel.Result? = null

    override fun onCreate(savedInstanceState: Bundle?) {
        super.onCreate(savedInstanceState)
        if (Build.VERSION.SDK_INT >= Build.VERSION_CODES.O_MR1) {
            setShowWhenLocked(true)
            setTurnScreenOn(true)
        } else {
            @Suppress("DEPRECATION")
            window.addFlags(
                WindowManager.LayoutParams.FLAG_SHOW_WHEN_LOCKED or
                    WindowManager.LayoutParams.FLAG_TURN_SCREEN_ON or
                    WindowManager.LayoutParams.FLAG_KEEP_SCREEN_ON
            )
        }
    }

    override fun configureFlutterEngine(flutterEngine: FlutterEngine) {
        super.configureFlutterEngine(flutterEngine)
        MethodChannel(flutterEngine.dartExecutor.binaryMessenger, callChannel).setMethodCallHandler { call, result ->
            when (call.method) {
                "startCallService" -> {
                    val peerName = call.argument<String>("peerName") ?: "AstroSubam Call"
                    val isVideo = call.argument<Boolean>("isVideo") ?: false
                    val intent = Intent(this, OngoingCallService::class.java).apply {
                        action = OngoingCallService.ACTION_START
                        putExtra(OngoingCallService.EXTRA_PEER_NAME, peerName)
                        putExtra(OngoingCallService.EXTRA_IS_VIDEO, isVideo)
                    }
                    ContextCompat.startForegroundService(this, intent)
                    result.success(true)
                }
                "stopCallService" -> {
                    val intent = Intent(this, OngoingCallService::class.java).apply {
                        action = OngoingCallService.ACTION_STOP
                    }
                    startService(intent)
                    result.success(true)
                }
                "minimizeToBackground" -> {
                    moveTaskToBack(true)
                    result.success(true)
                }
                "openInAppPayment" -> {
                    val url = call.argument<String>("url") ?: ""
                    if (url.isNotEmpty()) {
                        pendingPaymentResult = result
                        // Launch Chrome Custom Tab (In-App Inline Browser) with AstroSubam #0B4A41 header
                        // so Razorpay Checkout displays full UPI Intent (GPay, PhonePe, Paytm, UPI QR)
                        val customTabIntent = Intent(Intent.ACTION_VIEW, Uri.parse(url)).apply {
                            val extras = Bundle()
                            extras.putBinder("android.support.customtabs.extra.SESSION", null as IBinder?)
                            putExtras(extras)
                            putExtra("android.support.customtabs.extra.TOOLBAR_COLOR", Color.parseColor("#0B4A41"))
                            putExtra("android.support.customtabs.extra.TITLE_VISIBILITY", 1)
                            putExtra("android.support.customtabs.extra.ENABLE_URLBAR_HIDING", true)
                            setPackage("com.android.chrome")
                        }
                        try {
                            startActivity(customTabIntent)
                        } catch (_: Exception) {
                            // Fallback to default browser if Chrome package is unavailable
                            val fallbackIntent = Intent(Intent.ACTION_VIEW, Uri.parse(url))
                            startActivity(fallbackIntent)
                        }
                    } else {
                        result.success(mapOf("paid" to false))
                    }
                }
                "openUrl" -> {
                    val url = call.argument<String>("url") ?: ""
                    if (url.isNotEmpty()) {
                        val intent = Intent(Intent.ACTION_VIEW, Uri.parse(url))
                        intent.addFlags(Intent.FLAG_ACTIVITY_NEW_TASK)
                        startActivity(intent)
                        result.success(true)
                    } else {
                        result.success(false)
                    }
                }
                else -> result.notImplemented()
            }
        }
    }

    override fun onNewIntent(intent: Intent) {
        super.onNewIntent(intent)
        setIntent(intent)
        val data = intent.data
        if (data != null && data.scheme == "astrosubam" && data.host == "payment-done") {
            val cb = pendingPaymentResult
            pendingPaymentResult = null
            val paid = data.getQueryParameter("paid") == "1"
            val newBal = data.getQueryParameter("new_balance")?.toDoubleOrNull() ?: -1.0
            val pid = data.getQueryParameter("payment_id") ?: ""
            cb?.success(mapOf("paid" to paid, "new_balance" to newBal, "payment_id" to pid))
        }
    }

    override fun onResume() {
        super.onResume()
        val data = intent?.data
        if (data != null && data.scheme == "astrosubam" && data.host == "payment-done") {
            val cb = pendingPaymentResult
            pendingPaymentResult = null
            val paid = data.getQueryParameter("paid") == "1"
            val newBal = data.getQueryParameter("new_balance")?.toDoubleOrNull() ?: -1.0
            val pid = data.getQueryParameter("payment_id") ?: ""
            intent?.data = null
            cb?.success(mapOf("paid" to paid, "new_balance" to newBal, "payment_id" to pid))
            return
        }
        val cb = pendingPaymentResult
        if (cb != null) {
            pendingPaymentResult = null
            cb.success(mapOf("paid" to false, "closed" to true))
        }
    }

    @Suppress("DEPRECATION")
    override fun onActivityResult(requestCode: Int, resultCode: Int, data: Intent?) {
        super.onActivityResult(requestCode, resultCode, data)
        if (requestCode == reqRazorpayCheckout) {
            val cb = pendingPaymentResult
            pendingPaymentResult = null
            if (resultCode == RESULT_OK && data != null) {
                cb?.success(
                    mapOf(
                        "paid" to data.getBooleanExtra(RazorpayCheckoutActivity.EXTRA_PAID, false),
                        "new_balance" to data.getDoubleExtra(RazorpayCheckoutActivity.EXTRA_NEW_BALANCE, -1.0),
                        "payment_id" to (data.getStringExtra(RazorpayCheckoutActivity.EXTRA_PAYMENT_ID) ?: "")
                    )
                )
            } else {
                cb?.success(mapOf("paid" to false))
            }
        }
    }
}
