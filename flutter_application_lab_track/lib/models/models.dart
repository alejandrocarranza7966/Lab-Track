
enum UserRole {
  paciente,
  odontologo,
  clinica,
}

class UserModel {
  final String id;
  final String name;
  final String email;
  final String password;
  final UserRole role;
  final String? phone;
  final String? document;
  final String? nit;
  final String? address;
  final String? specialty;
  final String? registration;

  UserModel({
    required this.id,
    required this.name,
    required this.email,
    this.password = 'Demo1234',
    required this.role,
    this.phone,
    this.document,
    this.nit,
    this.address,
    this.specialty,
    this.registration,
  });
}

class PatientModel {
  final String id;
  final String? userId;
  final String name;
  final String document;
  final String? phone;
  final String email;
  final String clinicId;
  final String? doctorId;
  final DateTime? createdAt;

  PatientModel({
    required this.id,
    this.userId,
    required this.name,
    required this.document,
    this.phone,
    required this.email,
    required this.clinicId,
    this.doctorId,
    this.createdAt,
  });
}

class OrderHistoryModel {
  final String action;
  final String from;
  final String to;
  final String note;
  final String user;
  final String role;
  final DateTime date;

  OrderHistoryModel({
    required this.action,
    required this.from,
    required this.to,
    required this.note,
    required this.user,
    this.role = '',
    required this.date,
  });
}

class OrderModel {
  final String id;
  final String patientId;
  final String doctorId;
  final String clinicId;
  final String type;
  final String description;
  final String status;
  final String stage;
  final double progress;
  final DateTime? createdAt;
  final DateTime delivery;
  final bool incomplete;
  final String observations;
  final List<OrderHistoryModel> history;

  OrderModel({
    required this.id,
    required this.patientId,
    required this.doctorId,
    required this.clinicId,
    required this.type,
    required this.description,
    required this.status,
    required this.stage,
    required this.progress,
    this.createdAt,
    required this.delivery,
    this.incomplete = false,
    this.observations = '',
    this.history = const [],
  });
}

class ClinicDoctorLinkModel {
  final String id;
  final String clinicId;
  final String doctorId;
  final String status;
  final DateTime createdAt;

  ClinicDoctorLinkModel({
    required this.id,
    required this.clinicId,
    required this.doctorId,
    required this.status,
    required this.createdAt,
  });
}
