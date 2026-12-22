package com.astrosubam.astrosubam_app

import android.annotation.SuppressLint
import android.app.Activity
import android.content.Intent
import android.graphics.Color
import android.net.Uri
import android.os.Bundle
import android.util.TypedValue
import android.view.Gravity
import android.view.View
import android.webkit.JavascriptInterface
import android.webkit.WebChromeClient
import android.webkit.WebResourceRequest
import android.webkit.WebSettings
import android.webkit.WebView
import android.webkit.WebViewClient
import android.widget.LinearLayout
import android.widget.ProgressBar
import android.widget.TextView

class RazorpayCheckoutActivity : Activity() {
    companion object {
        const val EXTRA_URL = "checkout_url"
        const val EXTRA_PAID = "paid"
        const val EXTRA_NEW_BALANCE = "new_balance"
        const val EXTRA_PAYMENT_ID = "payment_id"
    }

    private lateinit var webView: WebView
    private lateinit var progressBar: ProgressBar

    @SuppressLint("SetJavaScriptEnabled")
    override fun onCreate(savedInstanceState: Bundle?) {
        super.onCreate(savedInstanceState)

        val root = LinearLayout(this).apply {
            orientation = LinearLayout.VERTICAL
            fitsSystemWindows = true
            setBackgroundColor(Color.parseColor("#031713"))
        }

        // Sleek App-Native Top Header Bar
        val header = LinearLayout(this).apply {
            orientation = LinearLayout.HORIZONTAL
            gravity = Gravity.CENTER_VERTICAL
            setBackgroundColor(Color.parseColor("#0B4A41"))
            val padH = dp(12)
            val padV = dp(12)
            setPadding(padH, padV, padH, padV)
        }

        val backBtn = TextView(this).apply {
            text = "✕"
            setTextColor(Color.WHITE)
            setTextSize(TypedValue.COMPLEX_UNIT_SP, 18f)
            setPadding(dp(8), dp(4), dp(14), dp(4))
            setOnClickListener {
                setResult(RESULT_CANCELED)
                finish()
            }
        }

        val titleView = TextView(this).apply {
            text = "AstroSubam • Secure Payment"
            setTextColor(Color.parseColor("#FACC15"))
            setTextSize(TypedValue.COMPLEX_UNIT_SP, 15f)
            paint.isFakeBoldText = true
        }

        header.addView(backBtn)
        header.addView(titleView)

        progressBar = ProgressBar(this, null, android.R.attr.progressBarStyleHorizontal).apply {
            layoutParams = LinearLayout.LayoutParams(
                LinearLayout.LayoutParams.MATCH_PARENT,
                dp(3)
            )
            max = 100
        }

        webView = WebView(this).apply {
            layoutParams = LinearLayout.LayoutParams(
                LinearLayout.LayoutParams.MATCH_PARENT,
                0,
                1f
            )
            settings.javaScriptEnabled = true
            settings.domStorageEnabled = true
            settings.javaScriptCanOpenWindowsAutomatically = true
            settings.setSupportMultipleWindows(false)
            settings.mixedContentMode = WebSettings.MIXED_CONTENT_COMPATIBILITY_MODE
            // Strip "; wv" so Razorpay Checkout enables full UPI Intent (GPay, PhonePe, Paytm)
            settings.userAgentString = settings.userAgentString.replace("; wv", "")
            addJavascriptInterface(PaymentBridge(), "AndroidPayment")

            webChromeClient = object : WebChromeClient() {
                override fun onProgressChanged(view: WebView?, newProgress: Int) {
                    progressBar.visibility = if (newProgress < 100) View.VISIBLE else View.GONE
                    progressBar.progress = newProgress
                }
            }

            webViewClient = object : WebViewClient() {
                override fun shouldOverrideUrlLoading(view: WebView?, request: WebResourceRequest?): Boolean {
                    val url = request?.url?.toString() ?: return false
                    if (url.startsWith("http://") || url.startsWith("https://")) {
                        return false
                    }
                    // Handle UPI deep links (GPay, PhonePe, Paytm, BHIM, intent://)
                    return try {
                        val intent = if (url.startsWith("intent://")) {
                            Intent.parseUri(url, Intent.URI_INTENT_SCHEME)
                        } else {
                            Intent(Intent.ACTION_VIEW, Uri.parse(url))
                        }
                        startActivity(intent)
                        true
                    } catch (_: Exception) {
                        true
                    }
                }
            }
        }

        root.addView(header)
        root.addView(progressBar)
        root.addView(webView)
        setContentView(root)

        val targetUrl = intent.getStringExtra(EXTRA_URL) ?: ""
        if (targetUrl.isEmpty()) {
            setResult(RESULT_CANCELED)
            finish()
            return
        }
        webView.loadUrl(targetUrl)
    }

    override fun onBackPressed() {
        if (::webView.isInitialized && webView.canGoBack()) {
            webView.goBack()
        } else {
            setResult(RESULT_CANCELED)
            super.onBackPressed()
        }
    }

    private fun dp(v: Int): Int =
        TypedValue.applyDimension(TypedValue.COMPLEX_UNIT_DIP, v.toFloat(), resources.displayMetrics).toInt()

    inner class PaymentBridge {
        @JavascriptInterface
        fun onSuccess(newBalance: Double, paymentId: String) {
            runOnUiThread {
                val resIntent = Intent().apply {
                    putExtra(EXTRA_PAID, true)
                    putExtra(EXTRA_NEW_BALANCE, newBalance)
                    putExtra(EXTRA_PAYMENT_ID, paymentId)
                }
                setResult(RESULT_OK, resIntent)
                finish()
            }
        }

        @JavascriptInterface
        fun onCancel() {
            runOnUiThread {
                setResult(RESULT_CANCELED)
                finish()
            }
        }
    }
}
