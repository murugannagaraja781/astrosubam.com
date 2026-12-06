# Agora RTC Engine & Iris ProGuard Rules
-keep class io.agora.** { *; }
-dontwarn io.agora.**
-keep class io.agora.iris.** { *; }
-dontwarn io.agora.iris.**
-keep class io.agora.rtc2.** { *; }
-dontwarn io.agora.rtc2.**

# CallKit & Local Notifications ProGuard Rules
-keep class com.hiennv.flutter_callkit_incoming.** { *; }
-dontwarn com.hiennv.flutter_callkit_incoming.**
-keep class com.dexterous.flutterlocalnotifications.** { *; }
-dontwarn com.dexterous.flutterlocalnotifications.**

