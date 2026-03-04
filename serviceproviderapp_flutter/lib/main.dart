import 'dart:async';
import 'dart:convert';

import 'package:flutter/material.dart';
import 'package:flutter/services.dart';
import 'package:fluttertoast/fluttertoast.dart';
import 'package:http/http.dart' as http;
import 'package:permission_handler/permission_handler.dart';
import 'package:telephony/telephony.dart';

void main() {
  runApp(const ServiceProviderApp());
}

class ServiceProviderApp extends StatelessWidget {
  const ServiceProviderApp({super.key});

  @override
  Widget build(BuildContext context) {
    return MaterialApp(
      title: 'ServiceProviderApp - SMS Gateway',
      debugShowCheckedModeBanner: false,
      theme: ThemeData(
        colorScheme: ColorScheme.fromSeed(seedColor: Colors.blue),
        useMaterial3: true,
      ),
      home: const GatewayHomePage(),
    );
  }
}

class GatewayHomePage extends StatefulWidget {
  const GatewayHomePage({super.key});

  @override
  State<GatewayHomePage> createState() => _GatewayHomePageState();
}

class _GatewayHomePageState extends State<GatewayHomePage> {
  final Telephony telephony = Telephony.instance;
  static const platform = MethodChannel('com.example.serviceproviderapp/sms');

  Timer? _pollingTimer;
  bool _isPolling = true;
  int _pollCount = 0;
  String _lastStatus = "Initializing...";
  bool _permissionGranted = false;
  List<SmsMessage> _receivedMessages = [];

  final List<Map<String, String>> _sentOtpLogs =
      []; // For future use: store sent OTP details for display/logging

  static const String baseUrl = 'http://192.168.8.102/serviceproviderapp/';

  @override
  void initState() {
    super.initState();
    _initialize();
  }

  @override
  void dispose() {
    _pollingTimer?.cancel();
    super.dispose();
  }

  Future<void> _initialize() async {
    print('📱 Initializing app...');

    var status = await Permission.sms.status;
    var receiveStatus = await Permission.sms.status;
    print('🔐 Initial SMS Permission Status: ${status.name}');

    if (!status.isGranted) {
      print('📋 Requesting SMS permission...');
      status = await Permission.sms.request();
      print('🔐 Permission after request: ${status.name}');
    }

    setState(() {
      _permissionGranted = status.isGranted;
      _lastStatus = _permissionGranted
          ? "Permission granted • Polling started"
          : "SMS permission denied • Cannot send OTPs";
    });

    if (_permissionGranted) {
      print('✅ Starting polling and SMS listener...');
      _startPolling();
      _listenForIncomingSms();
    } else if (status.isPermanentlyDenied) {
      print('❌ Permission permanently denied - opening app settings');
      await openAppSettings();
      Fluttertoast.showToast(
        msg:
            "Buksan ang Settings → Apps → ServiceProviderApp → Permissions → SMS → Allow",
        toastLength: Toast.LENGTH_LONG,
        gravity: ToastGravity.CENTER,
        backgroundColor: Colors.red,
      );
    }
  }

  void _startPolling() {
    _pollingTimer?.cancel();
    _pollingTimer = Timer.periodic(const Duration(seconds: 5), (_) async {
      if (!_isPolling || !_permissionGranted) return;
      setState(() => _pollCount++);
      await _fetchAndProcessOtps();
    });
  }

  void _listenForIncomingSms() {
    print("📡 SMS listener registered");
    telephony.listenIncomingSms(
      onNewMessage: (SmsMessage message) {
        print('📨 Incoming SMS from ${message.address}: ${message.body}');
        setState(() {
          _receivedMessages.insert(0, message);
          if (_receivedMessages.length > 20) {
            _receivedMessages.removeLast();
          }
        });

        Fluttertoast.showToast(
          msg: "SMS received from ${message.address}",
          backgroundColor: Colors.blue,
        );
      },
      listenInBackground: false,
    );
  }

  Future<void> _fetchAndProcessOtps() async {
    final url = '${baseUrl}forSendingOtp.php';
    print('Poll #$_pollCount → Fetching: $url');

    try {
      final response = await http
          .get(Uri.parse(url))
          .timeout(const Duration(seconds: 10));

      print('Status: ${response.statusCode} | Body: ${response.body}');

      if (response.statusCode != 200) {
        _updateStatus('Server error: ${response.statusCode}');
        return;
      }

      final dynamic decoded = json.decode(response.body);
      List<dynamic> pending = decoded is List
          ? decoded
          : (decoded['pending'] ?? []);

      print('Pending OTPs: ${pending.length}');

      if (pending.isEmpty) {
        _updateStatus('Walang pending OTP • Poll #$_pollCount');
        return;
      }

      for (final item in pending) {
        await _sendAndMarkOtp(item);
      }

      _updateStatus('Na-proseso ang ${pending.length} OTP • Poll #$_pollCount');
    } catch (e) {
      print('Fetch error: $e');
      _updateStatus('Error sa pagkuha: $e');
    }
  }

  Future<void> _sendAndMarkOtp(dynamic item) async {
    final id = item['id']?.toString();
    final mobile09 = item['mobileNumber']?.toString()?.trim();
    final message = item['smsString']?.toString();
    final otpNumber = item['otpNumber']?.toString();

    if (id == null ||
        mobile09 == null ||
        message == null ||
        otpNumber == null) {
      print('Invalid OTP data → skipping');
      return;
    }

    // Double-check permission status
    final smsPermission = await Permission.sms.status;
    print('📋 SMS Permission Status: ${smsPermission.name}');

    if (!smsPermission.isGranted) {
      print('❌ Permission NOT granted: ${smsPermission.name}');
      setState(() => _permissionGranted = false);
      _updateStatus('Permission denied • Requesting again...');

      final newStatus = await Permission.sms.request();
      if (!newStatus.isGranted) {
        _updateStatus('❌ Permission still denied!');
        Fluttertoast.showToast(
          msg: "SMS Permission required - Please allow in Settings",
          backgroundColor: Colors.red,
          toastLength: Toast.LENGTH_LONG,
        );
        return;
      }
      setState(() => _permissionGranted = true);
      print('✅ Permission now granted after request');
    }

    String sendNumber = mobile09;
    if (mobile09.startsWith('0') && mobile09.length == 11) {
      sendNumber = '+63${mobile09.substring(1)}';
    } else if (mobile09.startsWith('63')) {
      sendNumber = '+$mobile09';
    }

    print('🔍 Sending SMS:');
    print('   To: $sendNumber (normalized from $mobile09)');
    print('   Message: $message');
    print('   OTP ID: $id');

    try {
      print('📤 Calling sendSms via native channel...');
      print('   Device sending to: $sendNumber');
      print('   Message length: ${message.length} characters');

      // Send SMS using native Android SmsManager (more reliable than Telephony)
      final result = await platform.invokeMethod('sendSms', {
        'phoneNumber': sendNumber,
        'message': message,
      });

      print('✅ Native SMS sent: $result');

      setState(() {
        _sentOtpLogs.insert(0, {'to': sendNumber, 'message': message});
        if (_sentOtpLogs.length > 50) _sentOtpLogs.removeLast();
      });

      await Future.delayed(const Duration(milliseconds: 1500));
      print('  ✓ Moved to mark sent step');

      final markResponse = await http.post(
        Uri.parse('${baseUrl}markSent.php'),
        body: {'id': id, 'otpNumber': otpNumber},
      );

      print('  ✓ Mark response: ${markResponse.body}');

      Fluttertoast.showToast(
        msg: "Naipadala ang OTP sa $mobile09",
        backgroundColor: Colors.green,
      );
    } on Exception catch (e, stack) {
      print('❌❌❌ EXCEPTION CAUGHT ❌❌❌');
      print('   Exception Type: ${e.runtimeType}');
      print('   Exception Message: $e');
      print('   Stack trace:');
      print(stack);

      String errorMsg = '❌ Hindi naipadala';

      if (e.toString().contains('PlatformException')) {
        errorMsg += ': Device SMS Error - Walang SIM/SMS capability?';
        print('   ✓ Detected: PlatformException (native Android error)');
      } else if (e.toString().contains('SocketException')) {
        errorMsg += ': Network error - Walang WiFi/data?';
        print('   ✓ Detected: SocketException');
      } else if (e.toString().contains('Permission')) {
        errorMsg += ': SMS permission denied by OS';
        print('   ✓ Detected: Permission error');
      } else {
        errorMsg += ': Unknown error - ${e.toString().substring(0, 40)}';
        print('   ✓ Error type unknown');
      }

      print('   Final Toast Message: $errorMsg');

      Fluttertoast.showToast(
        msg: errorMsg,
        backgroundColor: Colors.red,
        toastLength: Toast.LENGTH_LONG,
      );
    }
  }

  void _updateStatus(String msg) {
    setState(() => _lastStatus = msg);
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: const Text('ServiceProviderApp Gateway'),
        actions: [
          IconButton(
            icon: Icon(
              _isPolling ? Icons.pause_circle_filled : Icons.play_circle_filled,
            ),
            onPressed: () {
              setState(() => _isPolling = !_isPolling);
              if (_isPolling) {
                _startPolling();
                Fluttertoast.showToast(msg: "Polling resumed");
              } else {
                _pollingTimer?.cancel();
                Fluttertoast.showToast(msg: "Polling paused");
              }
            },
          ),
        ],
      ),
      body: Padding(
        padding: const EdgeInsets.all(16.0),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.stretch,
          children: [
            Card(
              elevation: 4,
              child: Padding(
                padding: const EdgeInsets.all(20),
                child: Column(
                  children: [
                    Icon(
                      _permissionGranted ? Icons.sms : Icons.sms_failed,
                      size: 64,
                      color: _permissionGranted ? Colors.blue : Colors.red,
                    ),
                    const SizedBox(height: 16),
                    Text(
                      _permissionGranted
                          ? (_isPolling ? 'Gateway Active' : 'Gateway Paused')
                          : 'Permission Needed',
                      style: Theme.of(context).textTheme.titleLarge,
                    ),
                    const SizedBox(height: 8),
                    Text('Poll count: $_pollCount'),
                    const SizedBox(height: 8),
                    Text(
                      // 'Received SMS: ${_receivedMessages.length}',
                      'Sent OTP Count: ${_sentOtpLogs.length}',
                      style: const TextStyle(
                        color: Colors.blueAccent,
                        fontWeight: FontWeight.bold,
                      ),
                    ),
                    const SizedBox(height: 16),
                    Text(
                      _lastStatus,
                      textAlign: TextAlign.center,
                      style: TextStyle(
                        color:
                            _lastStatus.contains('Error') ||
                                _lastStatus.contains('denied')
                            ? Colors.red
                            : Colors.green[800],
                      ),
                    ),
                  ],
                ),
              ),
            ),
            const SizedBox(height: 16),
            if (_receivedMessages.isNotEmpty) ...[
              const Text(
                'Received SMS Messages:',
                style: TextStyle(fontWeight: FontWeight.bold, fontSize: 14),
              ),
              const SizedBox(height: 8),
              Expanded(
                child: ListView.builder(
                  itemCount: _receivedMessages.length,
                  itemBuilder: (context, index) {
                    final msg = _receivedMessages[index];
                    return Card(
                      margin: const EdgeInsets.symmetric(vertical: 4),
                      child: Padding(
                        padding: const EdgeInsets.all(12),
                        child: Column(
                          crossAxisAlignment: CrossAxisAlignment.start,
                          children: [
                            Text(
                              'From: ${msg.address}',
                              style: const TextStyle(
                                fontWeight: FontWeight.bold,
                                color: Colors.blue,
                              ),
                            ),
                            const SizedBox(height: 4),
                            Text(
                              msg.body ?? 'No body',
                              style: const TextStyle(fontSize: 13),
                            ),
                            const SizedBox(height: 4),
                            Text(
                              'Time: ${msg.date.toString().split('.')[0]}',
                              style: TextStyle(
                                fontSize: 11,
                                color: Colors.grey[600],
                              ),
                            ),
                          ],
                        ),
                      ),
                    );
                  },
                ),
              ),
              const SizedBox(height: 16),
              const Text(
                'Sent OTP Log:',
                style: TextStyle(fontWeight: FontWeight.bold),
              ),
              const SizedBox(height: 8),
              Expanded(
                child: _sentOtpLogs.isEmpty
                    ? const Center(
                        child: Text(
                          'No OTP sent yet.',
                          style: TextStyle(color: Colors.grey),
                        ),
                      )
                    : ListView.builder(
                        itemCount: _sentOtpLogs.length,
                        itemBuilder: (context, index) {
                          final log = _sentOtpLogs[index];
                          return Card(
                            margin: const EdgeInsets.symmetric(vertical: 4),
                            child: Padding(
                              padding: const EdgeInsets.all(8),
                              child: Column(
                                crossAxisAlignment: CrossAxisAlignment.start,
                                children: [
                                  Text(
                                    'To: ${log['to']}',
                                    style: const TextStyle(
                                      fontWeight: FontWeight.bold,
                                      color: Colors.blue,
                                    ),
                                  ),
                                  const SizedBox(height: 2),
                                  Text(log['message'] ?? ''),
                                ],
                              ),
                            ),
                          );
                        },
                      ),
              ),
            ] else
              Expanded(
                child: SingleChildScrollView(
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      /// RECEIVED SMS SECTION
                      if (_receivedMessages.isNotEmpty) ...[
                        const Text(
                          'Received SMS Messages:',
                          style: TextStyle(fontWeight: FontWeight.bold),
                        ),
                        const SizedBox(height: 8),
                        ..._receivedMessages.map(
                          (msg) => Card(
                            child: ListTile(
                              title: Text(msg.address ?? ''),
                              subtitle: Text(msg.body ?? ''),
                            ),
                          ),
                        ),
                      ] else
                        // const Text('No SMS received yet.'),
                        const SizedBox(height: 20),

                      /// SENT OTP SECTION
                      const Text(
                        'Sent OTP Log:',
                        style: TextStyle(fontWeight: FontWeight.bold),
                      ),
                      const SizedBox(height: 8),

                      if (_sentOtpLogs.isEmpty)
                        const Text('No OTP sent yet.')
                      else
                        ..._sentOtpLogs.map(
                          (log) => Card(
                            child: ListTile(
                              title: Text(log['to'] ?? ''),
                              subtitle: Text(log['message'] ?? ''),
                            ),
                          ),
                        ),
                    ],
                  ),
                ),
              ),
          ],
        ),
      ),
      floatingActionButton: FloatingActionButton.extended(
        onPressed: _permissionGranted ? _fetchAndProcessOtps : null,
        label: const Text('Check Now'),
        icon: const Icon(Icons.refresh),
        backgroundColor: _permissionGranted ? null : Colors.grey,
      ),
    );
  }
}
