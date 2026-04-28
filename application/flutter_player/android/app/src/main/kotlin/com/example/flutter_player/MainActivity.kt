package com.example.flutter_player

import android.annotation.SuppressLint
import android.provider.Settings
import android.net.wifi.WifiManager
import io.flutter.embedding.android.FlutterActivity
import io.flutter.embedding.engine.FlutterEngine
import io.flutter.plugin.common.MethodChannel
import java.io.BufferedReader
import java.io.File
import java.io.FileReader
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
        // 1) Prefer wlan0/eth0 via NetworkInterface
        try {
            val interfaces = Collections.list(NetworkInterface.getNetworkInterfaces())
            for (intf in interfaces) {
                val name = intf.name?.lowercase()
                if (name == "wlan0" || name == "eth0") {
                    val macBytes = intf.hardwareAddress ?: continue
                    val mac = macBytes.joinToString(":") { String.format("%02X", it) }
                    if (isValidMac(mac)) return mac
                }
            }
        } catch (_: Exception) {}

        // 1b) Any other physical interface with a valid MAC (skip loopback/virtual)
        try {
            val interfaces = Collections.list(NetworkInterface.getNetworkInterfaces())
            for (intf in interfaces) {
                val name = intf.name?.lowercase() ?: ""
                if (name.contains("lo") || name.contains("rmnet") || name.contains("tun") || name.contains("veth") || name.contains("p2p") || name.contains("dummy")) continue
                val macBytes = intf.hardwareAddress ?: continue
                val mac = macBytes.joinToString(":") { String.format("%02X", it) }
                if (isValidMac(mac)) return mac
            }
        } catch (_: Exception) {}

        // 2) Read from sysfs; try common names first, then scan all under /sys/class/net
        val preferred = listOf("eth0", "wlan0", "eth1", "wlan1")
        for (n in preferred) {
            val v = readSysMac(n)
            if (!v.isNullOrEmpty()) return v
        }
        try {
            val netDir = File("/sys/class/net")
            if (netDir.exists() && netDir.isDirectory) {
                netDir.listFiles()?.forEach { f ->
                    val name = f.name.lowercase()
                    if (name.contains("lo") || name.contains("rmnet") || name.contains("tun") || name.contains("veth") || name.contains("p2p") || name.contains("dummy")) return@forEach
                    val v = readSysMac(name)
                    if (!v.isNullOrEmpty()) return v
                }
            }
        } catch (_: Exception) {}

        // 3) WifiManager (older devices)
        try {
            val wm = applicationContext.getSystemService(WIFI_SERVICE) as WifiManager
            val mac = wm.connectionInfo?.macAddress
            if (!mac.isNullOrEmpty() && isValidMac(mac)) return mac.uppercase()
        } catch (_: Exception) {}

        // 4) System properties (OEM-set) via reflection (may work on some devices)
        val props = listOf(
            "ro.boot.wifimacaddr",
            "ro.boot.ethmacaddr",
            "ro.boot.macaddr",
            "persist.sys.wifi.mac",
            "ro.vendor.boot.wifimacaddr",
            "ro.vendor.boot.ethmacaddr",
            "persist.vendor.wifi.mac",
            "net.hostname"
        )
        for (p in props) {
            val v = getSystemProperty(p)
            if (!v.isNullOrEmpty() && isValidMac(v)) return v
        }

        return null
    }

    private fun readSysMac(iface: String): String? {
        return try {
            val file = File("/sys/class/net/$iface/address")
            if (!file.exists()) return null
            BufferedReader(FileReader(file)).use { br ->
                val raw = br.readLine()?.trim()?.uppercase()
                if (raw.isNullOrEmpty()) return null
                if (raw == "02:00:00:00:00:00" || raw == "00:00:00:00:00:00") return null
                raw
            }
        } catch (_: Exception) {
            null
        }
    }

    private fun isValidMac(mac: String?): Boolean {
        if (mac.isNullOrEmpty()) return false
        val m = mac.uppercase()
        if (m == "02:00:00:00:00:00" || m == "00:00:00:00:00:00") return false
        return Regex("^[0-9A-F]{2}(:[0-9A-F]{2}){5}$").matches(m)
    }

    private fun getSystemProperty(name: String): String? {
        return try {
            val clz = Class.forName("android.os.SystemProperties")
            val method = clz.getMethod("get", String::class.java)
            val value = method.invoke(null, name) as String
            val v = value.trim().uppercase()
            if (v.isEmpty()) null else v
        } catch (_: Exception) {
            null
        }
    }
}
