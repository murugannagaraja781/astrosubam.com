package com.astrosubam.astrosubam_app

import android.content.Intent
import android.net.Uri
import android.os.Build
import android.os.Bundle
import android.view.WindowManager
import androidx.core.content.ContextCompat
import io.flutter.embedding.android.FlutterActivity
import io.flutter.embedding.engine.FlutterEngine
import io.flutter.plugin.common.MethodChannel

class MainActivity : FlutterActivity() {
    private val callChannel = "com.astrosubam.app/call_fg_service"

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
}
