import 'package:flutter/foundation.dart';

import '../models/models.dart';

class AppState extends ChangeNotifier {
  UserModel? currentUser;

  final List<UserModel> demoUsers = [
    UserModel(
      id: 'PAC-001',
      name: 'Valentina Rojas',
      email: 'valentina@gmail.com',
      role: UserRole.paciente,
    ),
    UserModel(
      id: 'ODO-001',
      name: 'Dr. Santiago Mora',
      email: 'santiago@odontologo.com',
      role: UserRole.odontologo,
    ),
    UserModel(
      id: 'ODO-002',
      name: 'Dra. Elena Páez',
      email: 'elena@odontologo.com',
      role: UserRole.odontologo,
    ),
    UserModel(
      id: 'CLI-001',
      name: 'Clínica Sonrisa',
      email: 'contacto@clinica.com',
      role: UserRole.clinica,
    ),
    UserModel(
      id: 'CLI-002',
      name: 'Centro Oral Norte',
      email: 'info@centrooral.co',
      role: UserRole.clinica,
    ),
  ];

  final List<ClinicDoctorLinkModel> clinicDoctorLinks = [
    ClinicDoctorLinkModel(
      id: 'VIN-001',
      clinicId: 'CLI-001',
      doctorId: 'ODO-001',
      status: 'Activo',
      createdAt: DateTime(2025, 5, 20),
    ),
    ClinicDoctorLinkModel(
      id: 'VIN-002',
      clinicId: 'CLI-002',
      doctorId: 'ODO-001',
      status: 'Activo',
      createdAt: DateTime(2025, 5, 21),
    ),
    ClinicDoctorLinkModel(
      id: 'VIN-003',
      clinicId: 'CLI-001',
      doctorId: 'ODO-002',
      status: 'Pendiente',
      createdAt: DateTime(2025, 6, 10),
    ),
  ];

  final List<PatientModel> patients = [
    PatientModel(
      id: 'PAC-001',
      userId: 'PAC-001',
      name: 'Valentina Rojas',
      document: '1020458812',
      phone: '3001234567',
      email: 'valentina@gmail.com',
      doctorId: 'ODO-001',
      clinicId: 'CLI-001',
      createdAt: DateTime(2025, 5, 20),
    ),
    PatientModel(
      id: 'PAC-002',
      name: 'Mateo Castillo',
      document: '1020458813',
      phone: '3001234568',
      email: 'mateo@example.com',
      doctorId: 'ODO-001',
      clinicId: 'CLI-001',
      createdAt: DateTime(2025, 5, 21),
    ),
    PatientModel(
      id: 'PAC-003',
      name: 'Laura Méndez',
      document: '1020458814',
      phone: '3001234569',
      email: 'laura@example.com',
      doctorId: 'ODO-001',
      clinicId: 'CLI-001',
      createdAt: DateTime(2025, 5, 22),
    ),
    PatientModel(
      id: 'PAC-004',
      name: 'Andrés López',
      document: '1020458815',
      phone: '3001234570',
      email: 'andres@example.com',
      doctorId: 'ODO-001',
      clinicId: 'CLI-002',
      createdAt: DateTime(2025, 5, 23),
    ),
  ];

  final List<OrderModel> orders = [
    OrderModel(
      id: 'LT-001',
      patientId: 'PAC-001',
      doctorId: 'ODO-001',
      clinicId: 'CLI-001',
      type: 'Corona dental',
      description: 'Corona unitaria en zirconio, pieza 24, tono A2.',
      createdAt: DateTime(2025, 6, 2),
      delivery: DateTime(2025, 6, 20),
      status: 'En proceso',
      stage: 'Fabricación',
      progress: 58,
      observations: 'Diseño aprobado. Fabricación en curso.',
      incomplete: false,
      history: [
        OrderHistoryModel(
          date: DateTime(2025, 6, 10),
          user: 'Laboratorio Dental',
          role: 'laboratorio',
          action: 'Cambio de etapa',
          from: 'Diseño o modelado',
          to: 'Fabricación',
          note: 'Diseño aprobado.',
        ),
        OrderHistoryModel(
          date: DateTime(2025, 6, 5),
          user: 'Dr. Santiago Mora',
          role: 'odontologo',
          action: 'Cambio de etapa',
          from: 'Información revisada',
          to: 'Diseño o modelado',
          note: 'Registros completos.',
        ),
      ],
    ),
    OrderModel(
      id: 'LT-002',
      patientId: 'PAC-002',
      doctorId: 'ODO-001',
      clinicId: 'CLI-001',
      type: 'Prótesis parcial removible',
      description: 'Prótesis parcial removible superior.',
      createdAt: DateTime(2025, 5, 27),
      delivery: DateTime(2025, 6, 18),
      status: 'Requiere revisión',
      stage: 'Prueba clínica',
      progress: 72,
      observations: 'Pendiente confirmar resultado de la prueba clínica.',
      incomplete: false,
      history: [
        OrderHistoryModel(
          date: DateTime(2025, 6, 9),
          user: 'Dr. Santiago Mora',
          role: 'odontologo',
          action: 'Cambio de etapa',
          from: 'Fabricación',
          to: 'Prueba clínica',
          note: 'Prueba clínica pendiente.',
        ),
      ],
    ),
    OrderModel(
      id: 'LT-003',
      patientId: 'PAC-003',
      doctorId: 'ODO-001',
      clinicId: 'CLI-001',
      type: 'Puente dental',
      description: 'Puente dental de tres unidades.',
      createdAt: DateTime(2025, 5, 15),
      delivery: DateTime(2025, 6, 14),
      status: 'Finalizada',
      stage: 'Finalizada',
      progress: 92,
      observations: 'Lista para entrega en clínica.',
      incomplete: false,
      history: [
        OrderHistoryModel(
          date: DateTime(2025, 6, 12),
          user: 'Laboratorio Dental',
          role: 'laboratorio',
          action: 'Cambio de etapa',
          from: 'Control de calidad',
          to: 'Finalizada',
          note: 'Control de calidad aprobado.',
        ),
      ],
    ),
    OrderModel(
      id: 'LT-004',
      patientId: 'PAC-004',
      doctorId: 'ODO-001',
      clinicId: 'CLI-002',
      type: 'Corona sobre implante',
      description: 'Corona sobre implante dental.',
      createdAt: DateTime(2025, 6, 6),
      delivery: DateTime(2025, 6, 27),
      status: 'En proceso',
      stage: 'Diseño o modelado',
      progress: 38,
      observations: 'Pendiente confirmación del tono.',
      incomplete: true,
      history: [
        OrderHistoryModel(
          date: DateTime(2025, 6, 11),
          user: 'Dr. Santiago Mora',
          role: 'odontologo',
          action: 'Actualización',
          from: 'Solicitud registrada',
          to: 'Diseño o modelado',
          note: 'Pendiente confirmar tono.',
        ),
      ],
    ),
  ];

  UserModel? authenticate({
    required String email,
    required String password,
    required UserRole role,
  }) {
    if (password != 'Demo1234') {
      return null;
    }

    for (final user in demoUsers) {
      if (user.email.toLowerCase() == email.trim().toLowerCase() &&
          user.role == role) {
        setCurrentUser(user);
        return user;
      }
    }

    return null;
  }

  void setCurrentUser(UserModel user) {
    currentUser = user;
    notifyListeners();
  }

  void logout() {
    currentUser = null;
    notifyListeners();
  }

  void addPatient(PatientModel patient) {
    patients.add(patient);
    notifyListeners();
  }

  void addOrder(OrderModel order) {
    orders.add(order);
    notifyListeners();
  }

  OrderModel? updateOrderStage({
    required String orderId,
    required String newStage,
    required double newProgress,
    required String newStatus,
    required String observation,
    required String user,
    String role = 'Odontólogo',
  }) {
    final index = orders.indexWhere((order) => order.id == orderId);

    if (index == -1) {
      return null;
    }

    final oldOrder = orders[index];
    final now = DateTime.now();

    final newHistoryItem = OrderHistoryModel(
      date: now,
      user: user,
      role: role,
      action: 'Cambio de etapa',
      from: oldOrder.stage,
      to: newStage,
      note: observation.trim().isEmpty
          ? 'Se actualizó la etapa de la orden.'
          : observation.trim(),
    );

    final updatedOrder = OrderModel(
      id: oldOrder.id,
      patientId: oldOrder.patientId,
      doctorId: oldOrder.doctorId,
      clinicId: oldOrder.clinicId,
      type: oldOrder.type,
      description: oldOrder.description,
      status: newStatus,
      stage: newStage,
      progress: newProgress,
      createdAt: oldOrder.createdAt,
      delivery: oldOrder.delivery,
      incomplete: oldOrder.incomplete,
      observations: observation.trim().isEmpty
          ? oldOrder.observations
          : observation.trim(),
      history: [
        ...oldOrder.history,
        newHistoryItem,
      ],
    );

    orders[index] = updatedOrder;

    notifyListeners();

    return updatedOrder;
  }

  void addClinicDoctorLink(ClinicDoctorLinkModel link) {
    final exists = clinicDoctorLinks.any(
      (item) =>
          item.clinicId == link.clinicId &&
          item.doctorId == link.doctorId,
    );

    if (exists) return;

    clinicDoctorLinks.add(link);
    notifyListeners();
  }

  void updateClinicDoctorLinkStatus(
    String linkId,
    String newStatus,
  ) {
    final index = clinicDoctorLinks.indexWhere(
      (link) => link.id == linkId,
    );

    if (index == -1) return;

    final oldLink = clinicDoctorLinks[index];

    clinicDoctorLinks[index] = ClinicDoctorLinkModel(
      id: oldLink.id,
      clinicId: oldLink.clinicId,
      doctorId: oldLink.doctorId,
      status: newStatus,
      createdAt: oldLink.createdAt,
    );

    notifyListeners();
  }
}