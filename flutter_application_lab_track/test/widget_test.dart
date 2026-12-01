import 'package:flutter_test/flutter_test.dart';
import 'package:flutter_application_lab_track/main.dart';

void main() {
  testWidgets('LAB-TRACK inicia correctamente', (WidgetTester tester) async {
    await tester.pumpWidget(const LabTrackApp());

    expect(find.text('LAB-TRACK'), findsOneWidget);
  });
}