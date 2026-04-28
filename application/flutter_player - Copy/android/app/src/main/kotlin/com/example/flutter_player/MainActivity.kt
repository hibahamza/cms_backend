package com.example.flutter_player

import android.annotation.SuppressLint
import android.provider.Settings
import io.flutter.embedding.android.FlutterActivity
import io.flutter.embedding.engine.FlutterEngine
import io.flutter.plugin.common.MethodChannel
import java.net.NetworkInterface
import java.util.Collections

class MainActivity: FlutterActivity() {
    private val CHANNEL = "device.info"

    override fun configureFlutterEngine(flutterEngine: FlutterEngine) {
        super.configureFlutterEngine(flutterEngine)
        MethodChannel(flutterEngine.dartExecutor.binaryMessenger, CHANNEL).setMethodCallHandler { call, result ->
            when (call.method) {
                "getMacAddress" -> {
                    val mac = getMacAddress()
                    if (!mac.isNullOrEmpty()) result.success(mac) else result.error("UNAVAILABLE", "MAC not available", null)
                }
                "getAndroidId" -> {
                    val id = getAndroidId()
                    if (id != null) result.success(id) else result.error("UNAVAILABLE", "Android ID not available", null)
                }
                else -> result.notImplemented()
            }
        }
    }

    @SuppressLint("HardwareIds")
    private fun getAndroidId(): String? {
        return Settings.Secure.getString(contentResolver, Settings.Secure.ANDROID_ID)
    }

    private fun getMacAddress(): String? {
        return try {
            val interfaces = Collections.list(NetworkInterface.getNetworkInterfaces())
            for (intf in interfaces) {
                val name = intf.name?.lowercase()
                if (name == "wlan0" || name == "eth0") {
                    val macBytes = intf.hardwareAddress ?: continue
                    val mac = macBytes.joinToString(":") { String.format("%02X", it) }
                    if (mac.isNotEmpty() && mac != "02:00:00:00:00:00") return mac
                }
            }
            null
        } catch (e: Exception) {
            null
        }
    }
}
