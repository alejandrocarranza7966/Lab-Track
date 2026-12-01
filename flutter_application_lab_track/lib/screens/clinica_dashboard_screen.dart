import 'package:flutter/material.dart';

import '../models/models.dart';
import '../state/app_state.dart';
import '../theme/app_colors.dart';

class ClinicaDashboardScreen extends StatefulWidget {
  final AppState appState;
  final UserModel user;

  const ClinicaDashboardScreen({
    super.key,
    required this.appState,
    required this.user,
  });

  @override
  State<ClinicaDashboardScreen> createState() =>
      _ClinicaDashboardScreenState();
}

class _ClinicaDashboardScreenState extends State<ClinicaDashboardScreen> {
  int selectedIndex = 0;

  final TextEditingController searchController = TextEditingController();

  String selectedOrderFilter = 'Todas';
  String? selectedTrackingOrderId;

  @override
  void initState() {
    super.initState();

    searchController.addListener(() {
      setState(() {});
    });
  }

  @override
  void dispose() {
    searchController.dispose();
    super.dispose();
  }

  List<PatientModel> get clinicPatients {
    return widget.appState.patients
        .where((patient) => patient.clinicId == widget.user.id)
        .toList();
  }

  List<OrderModel> get clinicOrders {
    return widget.appState.orders
        .where((order) => order.clinicId == widget.user.id)
        .toList();
  }

  List<UserModel> get clinicDoctors {
    final doctorIds = clinicOrders.map((order) => order.doctorId).toSet();

    return widget.appState.demoUsers
        .where(
          (user) =>
              user.role == UserRole.odontologo &&
              doctorIds.contains(user.id),
        )
        .toList();
  }

  List<ClinicDoctorLinkModel> get clinicLinks {
    return widget.appState.clinicDoctorLinks
        .where((link) => link.clinicId == widget.user.id)
        .toList();
  }

  List<ClinicDoctorLinkModel> get pendingLinks {
    return clinicLinks
        .where((link) => link.status == 'Pendiente')
        .toList();
  }

  List<OrderModel> get activeOrders {
    return clinicOrders
        .where(
          (order) =>
              order.status != 'Finalizada' &&
              order.status != 'Entregada',
        )
        .toList();
  }

  List<OrderModel> get finishedOrders {
    return clinicOrders
        .where(
          (order) =>
              order.status == 'Finalizada' ||
              order.status == 'Entregada',
        )
        .toList();
  }

  List<OrderModel> get reviewOrders {
    return clinicOrders
        .where(
          (order) => order.status.toLowerCase().contains('revisión'),
        )
        .toList();
  }

  List<OrderModel> get incompleteOrders {
    return clinicOrders.where((order) => order.incomplete).toList();
  }

  String get sectionTitle {
    switch (selectedIndex) {
      case 0:
        return 'Dashboard';
      case 1:
        return 'Odontólogos';
      case 2:
        return 'Vinculaciones';
      case 3:
        return 'Pacientes';
      case 4:
        return 'Órdenes';
      case 5:
        return 'Seguimiento';
      case 6:
        return 'Reportes';
      case 7:
        return 'Notificaciones';
      case 8:
        return 'Mi perfil';
      default:
        return 'Dashboard';
    }
  }

  void selectSection(int index) {
    setState(() {
      selectedIndex = index;
    });

    if (MediaQuery.of(context).size.width < 850) {
      Navigator.of(context).pop();
    }
  }

  void logout() {
    widget.appState.logout();

    Navigator.of(context).popUntil(
      (route) => route.isFirst,
    );
  }

  PatientModel? findPatient(String patientId) {
    for (final patient in widget.appState.patients) {
      if (patient.id == patientId) {
        return patient;
      }
    }

    return null;
  }

  UserModel? findDoctor(String doctorId) {
    for (final user in widget.appState.demoUsers) {
      if (user.id == doctorId) {
        return user;
      }
    }

    return null;
  }

  ClinicDoctorLinkModel? findLink(String linkId) {
    for (final link in widget.appState.clinicDoctorLinks) {
      if (link.id == linkId) {
        return link;
      }
    }

    return null;
  }

  String formatDate(DateTime date) {
    return '${date.day.toString().padLeft(2, '0')}/'
        '${date.month.toString().padLeft(2, '0')}/'
        '${date.year}';
  }

  @override
  Widget build(BuildContext context) {
    final isWide = MediaQuery.of(context).size.width >= 850;

    return Scaffold(
      backgroundColor: const Color(0xFFF4F7FB),
      drawer: isWide ? null : _buildDrawer(),
      appBar: isWide
          ? null
          : AppBar(
              backgroundColor: Colors.white,
              foregroundColor: const Color(0xFF172033),
              elevation: 0,
              title: Text(
                sectionTitle,
                style: const TextStyle(
                  fontWeight: FontWeight.w800,
                ),
              ),
            ),
      body: SafeArea(
        child: Row(
          children: [
            if (isWide) _buildSidebar(),
            Expanded(
              child: Column(
                children: [
                  if (isWide) _buildTopBar(),
                  Expanded(
                    child: SingleChildScrollView(
                      padding: EdgeInsets.all(isWide ? 30 : 20),
                      child: _buildCurrentSection(),
                    ),
                  ),
                ],
              ),
            ),
          ],
        ),
      ),
    );
  }

  Widget _buildSidebar() {
    return Container(
      width: 250,
      color: const Color(0xFF172033),
      child: Column(
        children: [
          const SizedBox(height: 30),
          const Text(
            'Lab-Track',
            style: TextStyle(
              color: Colors.white,
              fontSize: 24,
              fontWeight: FontWeight.w800,
            ),
          ),
          const SizedBox(height: 8),
          Text(
            'Panel de clínica',
            style: TextStyle(
              color: Colors.white.withValues(alpha: 0.65),
              fontSize: 12,
            ),
          ),
          const SizedBox(height: 30),
          Expanded(
            child: SingleChildScrollView(
              child: Column(
                children: [
                  _menuItem(0, Icons.dashboard_outlined, 'Dashboard'),
                  _menuItem(
                    1,
                    Icons.medical_services_outlined,
                    'Odontólogos',
                  ),
                  _menuItem(
                    2,
                    Icons.link_outlined,
                    'Vinculaciones',
                  ),
                  _menuItem(
                    3,
                    Icons.people_outline,
                    'Pacientes',
                  ),
                  _menuItem(
                    4,
                    Icons.assignment_outlined,
                    'Órdenes',
                  ),
                  _menuItem(
                    5,
                    Icons.track_changes_outlined,
                    'Seguimiento',
                  ),
                  _menuItem(
                    6,
                    Icons.bar_chart_outlined,
                    'Reportes',
                  ),
                  _menuItem(
                    7,
                    Icons.notifications_none_outlined,
                    'Notificaciones',
                  ),
                  _menuItem(
                    8,
                    Icons.person_outline,
                    'Mi perfil',
                  ),
                ],
              ),
            ),
          ),
          Padding(
            padding: const EdgeInsets.all(18),
            child: SizedBox(
              width: double.infinity,
              child: OutlinedButton.icon(
                onPressed: logout,
                icon: const Icon(Icons.logout),
                label: const Text('Cerrar sesión'),
                style: OutlinedButton.styleFrom(
                  foregroundColor: Colors.white,
                  side: BorderSide(
                    color: Colors.white.withValues(alpha: 0.3),
                  ),
                ),
              ),
            ),
          ),
        ],
      ),
    );
  }

  Widget _menuItem(
    int index,
    IconData icon,
    String label,
  ) {
    final selected = selectedIndex == index;

    return InkWell(
      onTap: () => selectSection(index),
      child: Container(
        margin: const EdgeInsets.symmetric(
          horizontal: 12,
          vertical: 3,
        ),
        padding: const EdgeInsets.symmetric(
          horizontal: 15,
          vertical: 13,
        ),
        decoration: BoxDecoration(
          color: selected
              ? AppColors.blue.withValues(alpha: 0.18)
              : Colors.transparent,
          borderRadius: BorderRadius.circular(10),
        ),
        child: Row(
          children: [
            Icon(
              icon,
              color: selected
                  ? Colors.white
                  : Colors.white.withValues(alpha: 0.65),
              size: 20,
            ),
            const SizedBox(width: 12),
            Expanded(
              child: Text(
                label,
                style: TextStyle(
                  color: selected
                      ? Colors.white
                      : Colors.white.withValues(alpha: 0.7),
                  fontWeight:
                      selected ? FontWeight.w700 : FontWeight.w500,
                  fontSize: 13,
                ),
              ),
            ),
          ],
        ),
      ),
    );
  }

  Widget _buildDrawer() {
    return Drawer(
      backgroundColor: const Color(0xFF172033),
      child: SafeArea(
        child: Column(
          children: [
            const SizedBox(height: 25),
            const Text(
              'Lab-Track',
              style: TextStyle(
                color: Colors.white,
                fontSize: 24,
                fontWeight: FontWeight.w800,
              ),
            ),
            const SizedBox(height: 8),
            Text(
              'Panel de clínica',
              style: TextStyle(
                color: Colors.white.withValues(alpha: 0.65),
                fontSize: 12,
              ),
            ),
            const SizedBox(height: 25),
            Expanded(
              child: SingleChildScrollView(
                child: Column(
                  children: [
                    _menuItem(0, Icons.dashboard_outlined, 'Dashboard'),
                    _menuItem(
                      1,
                      Icons.medical_services_outlined,
                      'Odontólogos',
                    ),
                    _menuItem(
                      2,
                      Icons.link_outlined,
                      'Vinculaciones',
                    ),
                    _menuItem(
                      3,
                      Icons.people_outline,
                      'Pacientes',
                    ),
                    _menuItem(
                      4,
                      Icons.assignment_outlined,
                      'Órdenes',
                    ),
                    _menuItem(
                      5,
                      Icons.track_changes_outlined,
                      'Seguimiento',
                    ),
                    _menuItem(
                      6,
                      Icons.bar_chart_outlined,
                      'Reportes',
                    ),
                    _menuItem(
                      7,
                      Icons.notifications_none_outlined,
                      'Notificaciones',
                    ),
                    _menuItem(
                      8,
                      Icons.person_outline,
                      'Mi perfil',
                    ),
                  ],
                ),
              ),
            ),
            Padding(
              padding: const EdgeInsets.all(18),
              child: SizedBox(
                width: double.infinity,
                child: OutlinedButton.icon(
                  onPressed: logout,
                  icon: const Icon(Icons.logout),
                  label: const Text('Cerrar sesión'),
                  style: OutlinedButton.styleFrom(
                    foregroundColor: Colors.white,
                    side: BorderSide(
                      color: Colors.white.withValues(alpha: 0.3),
                    ),
                  ),
                ),
              ),
            ),
          ],
        ),
      ),
    );
  }

  Widget _buildTopBar() {
    return Container(
      height: 78,
      padding: const EdgeInsets.symmetric(horizontal: 30),
      decoration: const BoxDecoration(
        color: Colors.white,
        border: Border(
          bottom: BorderSide(
            color: Color(0xFFE8EDF3),
          ),
        ),
      ),
      child: Row(
        children: [
          Expanded(
            child: Text(
              sectionTitle,
              style: const TextStyle(
                color: Color(0xFF172033),
                fontSize: 24,
                fontWeight: FontWeight.w800,
              ),
            ),
          ),
          CircleAvatar(
            backgroundColor: AppColors.blue.withValues(alpha: 0.1),
            child: const Icon(
              Icons.business_outlined,
              color: AppColors.blue,
            ),
          ),
          const SizedBox(width: 10),
          Text(
            widget.user.name,
            style: const TextStyle(
              fontWeight: FontWeight.w700,
              color: Color(0xFF172033),
            ),
          ),
        ],
      ),
    );
  }

  Widget _buildCurrentSection() {
    switch (selectedIndex) {
      case 0:
        return _buildDashboard();
      case 1:
        return _buildDoctors();
      case 2:
        return _buildLinks();
      case 3:
        return _buildPatients();
      case 4:
        return _buildOrders();
      case 5:
        return _buildTracking();
      case 6:
        return _buildReports();
      case 7:
        return _buildNotifications();
      case 8:
        return _buildProfile();
      default:
        return _buildDashboard();
    }
  }

  Widget _buildDashboard() {
    return Column(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        _buildWelcomeCard(),
        const SizedBox(height: 24),
        LayoutBuilder(
          builder: (context, constraints) {
            final columns = constraints.maxWidth > 900 ? 4 : 2;

            return GridView.count(
              crossAxisCount: columns,
              shrinkWrap: true,
              physics: const NeverScrollableScrollPhysics(),
              crossAxisSpacing: 16,
              mainAxisSpacing: 16,
              childAspectRatio: 1.7,
              children: [
                _statCard(
                  'Pacientes',
                  clinicPatients.length.toString(),
                  Icons.people_outline,
                ),
                _statCard(
                  'Odontólogos',
                  clinicDoctors.length.toString(),
                  Icons.medical_services_outlined,
                ),
                _statCard(
                  'Órdenes activas',
                  activeOrders.length.toString(),
                  Icons.assignment_outlined,
                ),
                _statCard(
                  'En revisión',
                  reviewOrders.length.toString(),
                  Icons.warning_amber_outlined,
                ),
              ],
            );
          },
        ),
        const SizedBox(height: 28),
        _sectionCard(
          title: 'Órdenes recientes',
          icon: Icons.assignment_outlined,
          child: clinicOrders.isEmpty
              ? _emptyState(
                  Icons.assignment_outlined,
                  'No hay órdenes registradas.',
                )
              : Column(
                  children: clinicOrders
                      .take(5)
                      .map(_orderPreview)
                      .toList(),
                ),
        ),
        const SizedBox(height: 20),
        _sectionCard(
          title: 'Alertas',
          icon: Icons.notifications_none_outlined,
          child: Column(
            children: [
              if (reviewOrders.isNotEmpty)
                _alertCard(
                  Icons.warning_amber_outlined,
                  'Órdenes requieren revisión',
                  '${reviewOrders.length} orden(es) necesitan atención.',
                ),
              if (incompleteOrders.isNotEmpty)
                _alertCard(
                  Icons.error_outline,
                  'Información incompleta',
                  '${incompleteOrders.length} orden(es) tienen información pendiente.',
                ),
              if (reviewOrders.isEmpty && incompleteOrders.isEmpty)
                _emptyState(
                  Icons.check_circle_outline,
                  'No hay alertas pendientes.',
                ),
            ],
          ),
        ),
      ],
    );
  }

  Widget _buildWelcomeCard() {
    return Container(
      width: double.infinity,
      padding: const EdgeInsets.all(28),
      decoration: BoxDecoration(
        gradient: const LinearGradient(
          colors: [
            Color(0xFF2563EB),
            Color(0xFF1D4ED8),
          ],
        ),
        borderRadius: BorderRadius.circular(20),
      ),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          const Text(
            'Bienvenido',
            style: TextStyle(
              color: Colors.white,
              fontSize: 15,
            ),
          ),
          const SizedBox(height: 5),
          Text(
            widget.user.name,
            style: const TextStyle(
              color: Colors.white,
              fontSize: 28,
              fontWeight: FontWeight.w800,
            ),
          ),
          const SizedBox(height: 8),
          Text(
            'Gestiona pacientes, odontólogos y órdenes desde un solo lugar.',
            style: TextStyle(
              color: Colors.white.withValues(alpha: 0.9),
              fontSize: 14,
            ),
          ),
        ],
      ),
    );
  }

  Widget _statCard(
    String title,
    String value,
    IconData icon,
  ) {
    return Container(
      padding: const EdgeInsets.all(18),
      decoration: BoxDecoration(
        color: Colors.white,
        borderRadius: BorderRadius.circular(17),
        border: Border.all(
          color: Colors.grey.withValues(alpha: 0.12),
        ),
      ),
      child: Row(
        children: [
          Container(
            width: 45,
            height: 45,
            decoration: BoxDecoration(
              color: AppColors.blue.withValues(alpha: 0.1),
              borderRadius: BorderRadius.circular(13),
            ),
            child: Icon(
              icon,
              color: AppColors.blue,
            ),
          ),
          const SizedBox(width: 13),
          Expanded(
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              mainAxisAlignment: MainAxisAlignment.center,
              children: [
                Text(
                  title,
                  style: TextStyle(
                    color: Colors.grey.shade600,
                    fontSize: 12,
                  ),
                ),
                const SizedBox(height: 3),
                Text(
                  value,
                  style: const TextStyle(
                    color: Color(0xFF172033),
                    fontSize: 22,
                    fontWeight: FontWeight.w800,
                  ),
                ),
              ],
            ),
          ),
        ],
      ),
    );
  }

  Widget _buildDoctors() {
    return _sectionCard(
      title: 'Odontólogos vinculados',
      icon: Icons.medical_services_outlined,
      child: clinicDoctors.isEmpty
          ? _emptyState(
              Icons.medical_services_outlined,
              'No hay odontólogos vinculados.',
            )
          : Column(
              children: clinicDoctors.map(_doctorCard).toList(),
            ),
    );
  }

  Widget _doctorCard(UserModel doctor) {
    final doctorOrders = clinicOrders
        .where((order) => order.doctorId == doctor.id)
        .length;

    return Container(
      margin: const EdgeInsets.only(bottom: 12),
      padding: const EdgeInsets.all(18),
      decoration: BoxDecoration(
        color: const Color(0xFFF8FAFC),
        borderRadius: BorderRadius.circular(15),
        border: Border.all(
          color: Colors.grey.withValues(alpha: 0.12),
        ),
      ),
      child: Row(
        children: [
          CircleAvatar(
            radius: 25,
            backgroundColor: AppColors.blue.withValues(alpha: 0.1),
            child: const Icon(
              Icons.medical_services_outlined,
              color: AppColors.blue,
            ),
          ),
          const SizedBox(width: 15),
          Expanded(
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Text(
                  doctor.name,
                  style: const TextStyle(
                    fontWeight: FontWeight.w800,
                    color: Color(0xFF172033),
                  ),
                ),
                const SizedBox(height: 4),
                Text(
                  doctor.email,
                  style: TextStyle(
                    color: Colors.grey.shade600,
                    fontSize: 12,
                  ),
                ),
                const SizedBox(height: 6),
                Text(
                  '$doctorOrders orden(es)',
                  style: const TextStyle(
                    color: AppColors.blue,
                    fontWeight: FontWeight.w700,
                    fontSize: 12,
                  ),
                ),
              ],
            ),
          ),
        ],
      ),
    );
  }

  Widget _buildLinks() {
    return Column(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        _sectionCard(
          title: 'Vinculaciones',
          icon: Icons.link_outlined,
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              if (clinicLinks.isEmpty)
                _emptyState(
                  Icons.link_off_outlined,
                  'No hay vinculaciones registradas.',
                )
              else
                ...clinicLinks.map(_linkCard),
            ],
          ),
        ),
        const SizedBox(height: 20),
        _sectionCard(
          title: 'Información',
          icon: Icons.info_outline,
          child: Text(
            'Desde este módulo la clínica puede revisar las relaciones '
            'con los odontólogos y gestionar las solicitudes de vinculación.',
            style: TextStyle(
              color: Colors.grey.shade700,
              height: 1.5,
            ),
          ),
        ),
      ],
    );
  }

  Widget _linkCard(ClinicDoctorLinkModel link) {
    final doctor = findDoctor(link.doctorId);

    return Container(
      width: double.infinity,
      margin: const EdgeInsets.only(bottom: 12),
      padding: const EdgeInsets.all(18),
      decoration: BoxDecoration(
        color: const Color(0xFFF8FAFC),
        borderRadius: BorderRadius.circular(15),
        border: Border.all(
          color: Colors.grey.withValues(alpha: 0.12),
        ),
      ),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Row(
            children: [
              CircleAvatar(
                backgroundColor: AppColors.blue.withValues(alpha: 0.1),
                child: const Icon(
                  Icons.medical_services_outlined,
                  color: AppColors.blue,
                ),
              ),
              const SizedBox(width: 13),
              Expanded(
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    Text(
                      doctor?.name ?? 'Odontólogo',
                      style: const TextStyle(
                        fontWeight: FontWeight.w800,
                        color: Color(0xFF172033),
                      ),
                    ),
                    const SizedBox(height: 3),
                    Text(
                      doctor?.email ?? 'Correo no disponible',
                      style: TextStyle(
                        color: Colors.grey.shade600,
                        fontSize: 12,
                      ),
                    ),
                  ],
                ),
              ),
              _linkStatusChip(link.status),
            ],
          ),
          const SizedBox(height: 14),
          Text(
            'Solicitud creada: ${formatDate(link.createdAt)}',
            style: TextStyle(
              color: Colors.grey.shade600,
              fontSize: 12,
            ),
          ),
          if (link.status == 'Pendiente') ...[
            const SizedBox(height: 15),
            Row(
              children: [
                Expanded(
                  child: OutlinedButton.icon(
                    onPressed: () {
                      widget.appState.updateClinicDoctorLinkStatus(
                        link.id,
                        'Rechazada',
                      );

                      setState(() {});

                      _showMessage(
                        'Solicitud rechazada.',
                      );
                    },
                    icon: const Icon(Icons.close),
                    label: const Text('Rechazar'),
                    style: OutlinedButton.styleFrom(
                      foregroundColor: Colors.red.shade700,
                    ),
                  ),
                ),
                const SizedBox(width: 10),
                Expanded(
                  child: ElevatedButton.icon(
                    onPressed: () {
                      widget.appState.updateClinicDoctorLinkStatus(
                        link.id,
                        'Activo',
                      );

                      setState(() {});

                      _showMessage(
                        'Solicitud aceptada correctamente.',
                      );
                    },
                    icon: const Icon(Icons.check),
                    label: const Text('Aceptar'),
                    style: ElevatedButton.styleFrom(
                      backgroundColor: AppColors.blue,
                      foregroundColor: Colors.white,
                    ),
                  ),
                ),
              ],
            ),
          ],
        ],
      ),
    );
  }

  Widget _linkStatusChip(String status) {
    Color background;
    Color foreground;

    switch (status) {
      case 'Activo':
        background = Colors.green.withValues(alpha: 0.1);
        foreground = Colors.green.shade700;
        break;
      case 'Pendiente':
        background = Colors.orange.withValues(alpha: 0.12);
        foreground = Colors.orange.shade800;
        break;
      case 'Rechazada':
        background = Colors.red.withValues(alpha: 0.1);
        foreground = Colors.red.shade700;
        break;
      default:
        background = Colors.grey.withValues(alpha: 0.1);
        foreground = Colors.grey.shade700;
    }

    return Container(
      padding: const EdgeInsets.symmetric(
        horizontal: 10,
        vertical: 6,
      ),
      decoration: BoxDecoration(
        color: background,
        borderRadius: BorderRadius.circular(20),
      ),
      child: Text(
        status,
        style: TextStyle(
          color: foreground,
          fontSize: 10,
          fontWeight: FontWeight.w800,
        ),
      ),
    );
  }

  void _showMessage(String message) {
    if (!mounted) return;

    ScaffoldMessenger.of(context).hideCurrentSnackBar();

    ScaffoldMessenger.of(context).showSnackBar(
      SnackBar(
        content: Text(message),
        behavior: SnackBarBehavior.floating,
      ),
    );
  }

  Widget _buildPatients() {
    final search = searchController.text.toLowerCase();

    final filtered = clinicPatients.where((patient) {
      return patient.name.toLowerCase().contains(search) ||
          patient.document.toLowerCase().contains(search) ||
          patient.email.toLowerCase().contains(search);
    }).toList();

    return Column(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        _sectionCard(
          title: 'Pacientes',
          icon: Icons.people_outline,
          child: Column(
            children: [
              TextField(
                controller: searchController,
                decoration: InputDecoration(
                  hintText: 'Buscar paciente...',
                  prefixIcon: const Icon(Icons.search),
                  filled: true,
                  fillColor: const Color(0xFFF8FAFC),
                  border: OutlineInputBorder(
                    borderRadius: BorderRadius.circular(12),
                    borderSide: BorderSide.none,
                  ),
                ),
              ),
              const SizedBox(height: 18),
              if (filtered.isEmpty)
                _emptyState(
                  Icons.people_outline,
                  'No se encontraron pacientes.',
                )
              else
                ...filtered.map(_patientCard),
            ],
          ),
        ),
      ],
    );
  }

  Widget _patientCard(PatientModel patient) {
    final doctor = patient.doctorId == null
        ? null
        : findDoctor(patient.doctorId!);

    return Container(
      margin: const EdgeInsets.only(bottom: 12),
      padding: const EdgeInsets.all(17),
      decoration: BoxDecoration(
        color: const Color(0xFFF8FAFC),
        borderRadius: BorderRadius.circular(14),
        border: Border.all(
          color: Colors.grey.withValues(alpha: 0.1),
        ),
      ),
      child: Row(
        children: [
          CircleAvatar(
            backgroundColor: AppColors.blue.withValues(alpha: 0.1),
            child: const Icon(
              Icons.person_outline,
              color: AppColors.blue,
            ),
          ),
          const SizedBox(width: 14),
          Expanded(
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Text(
                  patient.name,
                  style: const TextStyle(
                    fontWeight: FontWeight.w800,
                    color: Color(0xFF172033),
                  ),
                ),
                const SizedBox(height: 4),
                Text(
                  'Documento: ${patient.document}',
                  style: TextStyle(
                    color: Colors.grey.shade600,
                    fontSize: 12,
                  ),
                ),
                const SizedBox(height: 3),
                Text(
                  patient.email,
                  style: TextStyle(
                    color: Colors.grey.shade600,
                    fontSize: 12,
                  ),
                ),
                if (doctor != null) ...[
                  const SizedBox(height: 4),
                  Text(
                    'Odontólogo: ${doctor.name}',
                    style: const TextStyle(
                      color: AppColors.blue,
                      fontSize: 12,
                      fontWeight: FontWeight.w600,
                    ),
                  ),
                ],
              ],
            ),
          ),
        ],
      ),
    );
  }

  Widget _buildOrders() {
    List<OrderModel> filteredOrders;

    if (selectedOrderFilter == 'Todas') {
      filteredOrders = clinicOrders;
    } else {
      filteredOrders = clinicOrders
          .where((order) => order.status == selectedOrderFilter)
          .toList();
    }

    return Column(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        _sectionCard(
          title: 'Órdenes',
          icon: Icons.assignment_outlined,
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              Wrap(
                spacing: 8,
                runSpacing: 8,
                children: [
                  _filterButton('Todas'),
                  _filterButton('En proceso'),
                  _filterButton('Requiere revisión'),
                  _filterButton('Finalizada'),
                ],
              ),
              const SizedBox(height: 20),
              if (filteredOrders.isEmpty)
                _emptyState(
                  Icons.assignment_outlined,
                  'No hay órdenes para este filtro.',
                )
              else
                ...filteredOrders.map(_orderCard),
            ],
          ),
        ),
      ],
    );
  }

  Widget _filterButton(String value) {
    final selected = selectedOrderFilter == value;

    return OutlinedButton(
      onPressed: () {
        setState(() {
          selectedOrderFilter = value;
        });
      },
      style: OutlinedButton.styleFrom(
        backgroundColor:
            selected ? AppColors.blue : Colors.white,
        foregroundColor:
            selected ? Colors.white : const Color(0xFF172033),
        side: BorderSide(
          color: selected
              ? AppColors.blue
              : Colors.grey.withValues(alpha: 0.25),
        ),
      ),
      child: Text(value),
    );
  }

  Widget _orderCard(OrderModel order) {
    final patient = findPatient(order.patientId);
    final doctor = findDoctor(order.doctorId);

    return Container(
      margin: const EdgeInsets.only(bottom: 14),
      padding: const EdgeInsets.all(18),
      decoration: BoxDecoration(
        color: const Color(0xFFF8FAFC),
        borderRadius: BorderRadius.circular(15),
        border: Border.all(
          color: Colors.grey.withValues(alpha: 0.12),
        ),
      ),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Row(
            children: [
              Expanded(
                child: Text(
                  order.id,
                  style: const TextStyle(
                    color: AppColors.blue,
                    fontWeight: FontWeight.w800,
                  ),
                ),
              ),
              _statusChip(order.status),
            ],
          ),
          const SizedBox(height: 10),
          Text(
            order.type,
            style: const TextStyle(
              color: Color(0xFF172033),
              fontSize: 16,
              fontWeight: FontWeight.w800,
            ),
          ),
          const SizedBox(height: 6),
          Text(
            order.description,
            style: TextStyle(
              color: Colors.grey.shade700,
              height: 1.4,
            ),
          ),
          const SizedBox(height: 12),
          Wrap(
            spacing: 20,
            runSpacing: 8,
            children: [
              if (patient != null)
                _infoItem(
                  Icons.person_outline,
                  patient.name,
                ),
              if (doctor != null)
                _infoItem(
                  Icons.medical_services_outlined,
                  doctor.name,
                ),
              _infoItem(
                Icons.calendar_today_outlined,
                'Entrega: ${formatDate(order.delivery)}',
              ),
            ],
          ),
          const SizedBox(height: 15),
          LinearProgressIndicator(
            value: order.progress / 100,
            minHeight: 7,
            borderRadius: BorderRadius.circular(10),
            backgroundColor: Colors.grey.shade200,
            color: AppColors.blue,
          ),
          const SizedBox(height: 6),
          Text(
            '${order.progress.toStringAsFixed(0)}% · ${order.stage}',
            style: TextStyle(
              color: Colors.grey.shade600,
              fontSize: 11,
              fontWeight: FontWeight.w600,
            ),
          ),
        ],
      ),
    );
  }

  Widget _infoItem(
    IconData icon,
    String text,
  ) {
    return Row(
      mainAxisSize: MainAxisSize.min,
      children: [
        Icon(
          icon,
          size: 15,
          color: Colors.grey.shade600,
        ),
        const SizedBox(width: 5),
        Text(
          text,
          style: TextStyle(
            color: Colors.grey.shade700,
            fontSize: 12,
          ),
        ),
      ],
    );
  }

  Widget _buildTracking() {
    if (clinicOrders.isEmpty) {
      return _sectionCard(
        title: 'Seguimiento',
        icon: Icons.track_changes_outlined,
        child: _emptyState(
          Icons.track_changes_outlined,
          'No hay órdenes para realizar seguimiento.',
        ),
      );
    }

    final validSelectedOrder = clinicOrders.any(
      (order) => order.id == selectedTrackingOrderId,
    );

    final currentOrderId = validSelectedOrder
        ? selectedTrackingOrderId!
        : clinicOrders.first.id;

    final order = clinicOrders.firstWhere(
      (item) => item.id == currentOrderId,
    );

    final patient = findPatient(order.patientId);
    final doctor = findDoctor(order.doctorId);

    return Column(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        _sectionCard(
          title: 'Seleccionar orden',
          icon: Icons.assignment_outlined,
          child: DropdownButtonFormField<String>(
            initialValue: currentOrderId,
            decoration: InputDecoration(
              filled: true,
              fillColor: const Color(0xFFF8FAFC),
              border: OutlineInputBorder(
                borderRadius: BorderRadius.circular(12),
                borderSide: BorderSide.none,
              ),
            ),
            items: clinicOrders.map((item) {
              return DropdownMenuItem<String>(
                value: item.id,
                child: Text(
                  '${item.id} · ${item.type}',
                  overflow: TextOverflow.ellipsis,
                ),
              );
            }).toList(),
            onChanged: (value) {
              if (value == null) return;

              setState(() {
                selectedTrackingOrderId = value;
              });
            },
          ),
        ),
        const SizedBox(height: 20),
        _sectionCard(
          title: 'Seguimiento de orden',
          icon: Icons.track_changes_outlined,
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              Row(
                children: [
                  Expanded(
                    child: Text(
                      order.id,
                      style: const TextStyle(
                        color: AppColors.blue,
                        fontSize: 18,
                        fontWeight: FontWeight.w800,
                      ),
                    ),
                  ),
                  _statusChip(order.status),
                ],
              ),
              const SizedBox(height: 12),
              Text(
                order.type,
                style: const TextStyle(
                  fontSize: 20,
                  fontWeight: FontWeight.w800,
                  color: Color(0xFF172033),
                ),
              ),
              const SizedBox(height: 8),
              Text(
                order.description,
                style: TextStyle(
                  color: Colors.grey.shade700,
                  height: 1.5,
                ),
              ),
              const SizedBox(height: 18),
              if (patient != null)
                _infoItem(
                  Icons.person_outline,
                  'Paciente: ${patient.name}',
                ),
              const SizedBox(height: 8),
              if (doctor != null)
                _infoItem(
                  Icons.medical_services_outlined,
                  'Odontólogo: ${doctor.name}',
                ),
              const SizedBox(height: 20),
              LinearProgressIndicator(
                value: order.progress / 100,
                minHeight: 9,
                borderRadius: BorderRadius.circular(10),
                backgroundColor: Colors.grey.shade200,
                color: AppColors.blue,
              ),
              const SizedBox(height: 8),
              Text(
                '${order.progress.toStringAsFixed(0)}% completado',
                style: const TextStyle(
                  fontWeight: FontWeight.w700,
                  color: AppColors.blue,
                ),
              ),
              const SizedBox(height: 12),
              Text(
                'Entrega estimada: ${formatDate(order.delivery)}',
                style: TextStyle(
                  color: Colors.grey.shade700,
                  fontSize: 12,
                  fontWeight: FontWeight.w600,
                ),
              ),
            ],
          ),
        ),
        const SizedBox(height: 20),
        _sectionCard(
          title: 'Historial',
          icon: Icons.history,
          child: order.history.isEmpty
              ? _emptyState(
                  Icons.history,
                  'No hay historial disponible.',
                )
              : Column(
                  children: order.history.reversed.map((item) {
                    return Container(
                      margin: const EdgeInsets.only(bottom: 15),
                      padding: const EdgeInsets.only(left: 15),
                      decoration: const BoxDecoration(
                        border: Border(
                          left: BorderSide(
                            color: AppColors.blue,
                            width: 3,
                          ),
                        ),
                      ),
                      child: Column(
                        crossAxisAlignment: CrossAxisAlignment.start,
                        children: [
                          Text(
                            item.action,
                            style: const TextStyle(
                              fontWeight: FontWeight.w800,
                              color: Color(0xFF172033),
                            ),
                          ),
                          const SizedBox(height: 4),
                          Text(
                            item.from.isEmpty
                                ? item.to
                                : '${item.from} → ${item.to}',
                            style: const TextStyle(
                              color: AppColors.blue,
                              fontSize: 12,
                              fontWeight: FontWeight.w700,
                            ),
                          ),
                          const SizedBox(height: 4),
                          Text(
                            item.note,
                            style: TextStyle(
                              color: Colors.grey.shade700,
                              fontSize: 12,
                            ),
                          ),
                          const SizedBox(height: 4),
                          Text(
                            '${item.user} · ${formatDate(item.date)}',
                            style: TextStyle(
                              color: Colors.grey.shade500,
                              fontSize: 11,
                            ),
                          ),
                        ],
                      ),
                    );
                  }).toList(),
                ),
        ),
      ],
    );
  }

  Widget _buildReports() {
    final total = clinicOrders.length;
    final active = activeOrders.length;
    final finished = finishedOrders.length;
    final review = reviewOrders.length;

    return Column(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        _sectionCard(
          title: 'Resumen de órdenes',
          icon: Icons.bar_chart_outlined,
          child: Column(
            children: [
              _reportRow('Total de órdenes', total),
              _reportRow('Órdenes activas', active),
              _reportRow('Finalizadas', finished),
              _reportRow('En revisión', review),
            ],
          ),
        ),
        const SizedBox(height: 20),
        _sectionCard(
          title: 'Pacientes y odontólogos',
          icon: Icons.people_outline,
          child: Column(
            children: [
              _reportRow(
                'Pacientes registrados',
                clinicPatients.length,
              ),
              _reportRow(
                'Odontólogos vinculados',
                clinicDoctors.length,
              ),
            ],
          ),
        ),
      ],
    );
  }

  Widget _reportRow(
    String label,
    int value,
  ) {
    return Padding(
      padding: const EdgeInsets.symmetric(vertical: 9),
      child: Row(
        children: [
          Expanded(
            child: Text(
              label,
              style: const TextStyle(
                color: Color(0xFF172033),
                fontWeight: FontWeight.w600,
              ),
            ),
          ),
          Text(
            value.toString(),
            style: const TextStyle(
              color: AppColors.blue,
              fontSize: 18,
              fontWeight: FontWeight.w800,
            ),
          ),
        ],
      ),
    );
  }

  Widget _buildNotifications() {
    final notifications = <Widget>[];

    for (final order in clinicOrders) {
      if (order.status == 'Requiere revisión') {
        notifications.add(
          _notificationCard(
            Icons.warning_amber_outlined,
            'Orden ${order.id} requiere revisión',
            order.observations.isEmpty
                ? 'Revisa el estado de la orden.'
                : order.observations,
          ),
        );
      }

      if (order.stage == 'Fabricación') {
        notifications.add(
          _notificationCard(
            Icons.build_outlined,
            'Orden ${order.id} en fabricación',
            'La orden continúa avanzando en el proceso.',
          ),
        );
      }
    }

    for (final link in pendingLinks) {
      final doctor = findDoctor(link.doctorId);

      notifications.add(
        _notificationCard(
          Icons.link_outlined,
          'Solicitud de vinculación pendiente',
          '${doctor?.name ?? 'Un odontólogo'} tiene una solicitud pendiente.',
        ),
      );
    }

    return _sectionCard(
      title: 'Notificaciones',
      icon: Icons.notifications_none_outlined,
      child: notifications.isEmpty
          ? _emptyState(
              Icons.notifications_none_outlined,
              'No hay notificaciones.',
            )
          : Column(
              children: notifications,
            ),
    );
  }

  Widget _notificationCard(
    IconData icon,
    String title,
    String description,
  ) {
    return Container(
      width: double.infinity,
      margin: const EdgeInsets.only(bottom: 12),
      padding: const EdgeInsets.all(17),
      decoration: BoxDecoration(
        color: const Color(0xFFF8FAFC),
        borderRadius: BorderRadius.circular(14),
      ),
      child: Row(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Icon(
            icon,
            color: AppColors.blue,
          ),
          const SizedBox(width: 12),
          Expanded(
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Text(
                  title,
                  style: const TextStyle(
                    fontWeight: FontWeight.w800,
                    color: Color(0xFF172033),
                  ),
                ),
                const SizedBox(height: 4),
                Text(
                  description,
                  style: TextStyle(
                    color: Colors.grey.shade600,
                    fontSize: 12,
                    height: 1.4,
                  ),
                ),
              ],
            ),
          ),
        ],
      ),
    );
  }

  Widget _buildProfile() {
    return _sectionCard(
      title: 'Mi perfil',
      icon: Icons.person_outline,
      child: Column(
        children: [
          _profileRow(
            Icons.business_outlined,
            'Nombre',
            widget.user.name,
          ),
          _profileRow(
            Icons.email_outlined,
            'Correo',
            widget.user.email,
          ),
          _profileRow(
            Icons.phone_outlined,
            'Teléfono',
            widget.user.phone ?? 'No registrado',
          ),
          _profileRow(
            Icons.badge_outlined,
            'NIT',
            widget.user.nit ?? 'No registrado',
          ),
          _profileRow(
            Icons.location_on_outlined,
            'Dirección',
            widget.user.address ?? 'No registrada',
          ),
        ],
      ),
    );
  }

  Widget _profileRow(
    IconData icon,
    String label,
    String value,
  ) {
    return Padding(
      padding: const EdgeInsets.only(bottom: 16),
      child: Row(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Icon(
            icon,
            color: AppColors.blue,
            size: 20,
          ),
          const SizedBox(width: 12),
          SizedBox(
            width: 100,
            child: Text(
              label,
              style: TextStyle(
                color: Colors.grey.shade600,
                fontSize: 12,
                fontWeight: FontWeight.w600,
              ),
            ),
          ),
          Expanded(
            child: Text(
              value,
              style: const TextStyle(
                color: Color(0xFF172033),
                fontWeight: FontWeight.w700,
              ),
            ),
          ),
        ],
      ),
    );
  }

  Widget _sectionCard({
    required String title,
    required IconData icon,
    required Widget child,
  }) {
    return Container(
      width: double.infinity,
      padding: const EdgeInsets.all(22),
      decoration: BoxDecoration(
        color: Colors.white,
        borderRadius: BorderRadius.circular(18),
        border: Border.all(
          color: Colors.grey.withValues(alpha: 0.12),
        ),
      ),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Row(
            children: [
              Icon(
                icon,
                color: AppColors.blue,
                size: 21,
              ),
              const SizedBox(width: 9),
              Text(
                title,
                style: const TextStyle(
                  color: Color(0xFF172033),
                  fontSize: 17,
                  fontWeight: FontWeight.w800,
                ),
              ),
            ],
          ),
          const SizedBox(height: 18),
          child,
        ],
      ),
    );
  }

  Widget _orderPreview(OrderModel order) {
    return Container(
      margin: const EdgeInsets.only(bottom: 12),
      padding: const EdgeInsets.all(15),
      decoration: BoxDecoration(
        color: const Color(0xFFF8FAFC),
        borderRadius: BorderRadius.circular(13),
      ),
      child: Row(
        children: [
          Container(
            width: 42,
            height: 42,
            decoration: BoxDecoration(
              color: AppColors.blue.withValues(alpha: 0.1),
              borderRadius: BorderRadius.circular(11),
            ),
            child: const Icon(
              Icons.assignment_outlined,
              color: AppColors.blue,
            ),
          ),
          const SizedBox(width: 12),
          Expanded(
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Text(
                  order.id,
                  style: const TextStyle(
                    color: AppColors.blue,
                    fontWeight: FontWeight.w800,
                    fontSize: 12,
                  ),
                ),
                const SizedBox(height: 3),
                Text(
                  order.type,
                  style: const TextStyle(
                    color: Color(0xFF172033),
                    fontWeight: FontWeight.w700,
                  ),
                ),
              ],
            ),
          ),
          _statusChip(order.status),
        ],
      ),
    );
  }

  Widget _alertCard(
    IconData icon,
    String title,
    String description,
  ) {
    return Container(
      width: double.infinity,
      margin: const EdgeInsets.only(bottom: 12),
      padding: const EdgeInsets.all(15),
      decoration: BoxDecoration(
        color: const Color(0xFFFFF8E8),
        borderRadius: BorderRadius.circular(13),
      ),
      child: Row(
        children: [
          Icon(
            icon,
            color: Colors.orange.shade700,
          ),
          const SizedBox(width: 12),
          Expanded(
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Text(
                  title,
                  style: const TextStyle(
                    fontWeight: FontWeight.w800,
                    color: Color(0xFF172033),
                  ),
                ),
                const SizedBox(height: 3),
                Text(
                  description,
                  style: TextStyle(
                    color: Colors.grey.shade700,
                    fontSize: 12,
                  ),
                ),
              ],
            ),
          ),
        ],
      ),
    );
  }

  Widget _statusChip(String status) {
    Color background;
    Color foreground;

    if (status == 'Finalizada' || status == 'Entregada') {
      background = Colors.green.withValues(alpha: 0.1);
      foreground = Colors.green.shade700;
    } else if (status == 'Requiere revisión') {
      background = Colors.orange.withValues(alpha: 0.12);
      foreground = Colors.orange.shade800;
    } else if (status == 'Pendiente') {
      background = Colors.purple.withValues(alpha: 0.1);
      foreground = Colors.purple.shade700;
    } else {
      background = AppColors.blue.withValues(alpha: 0.1);
      foreground = AppColors.blue;
    }

    return Container(
      padding: const EdgeInsets.symmetric(
        horizontal: 10,
        vertical: 6,
      ),
      decoration: BoxDecoration(
        color: background,
        borderRadius: BorderRadius.circular(20),
      ),
      child: Text(
        status,
        style: TextStyle(
          color: foreground,
          fontSize: 10,
          fontWeight: FontWeight.w800,
        ),
      ),
    );
  }

  Widget _emptyState(
    IconData icon,
    String message,
  ) {
    return Padding(
      padding: const EdgeInsets.symmetric(vertical: 20),
      child: Center(
        child: Column(
          children: [
            Icon(
              icon,
              size: 40,
              color: Colors.grey.shade400,
            ),
            const SizedBox(height: 10),
            Text(
              message,
              textAlign: TextAlign.center,
              style: TextStyle(
                color: Colors.grey.shade600,
              ),
            ),
          ],
        ),
      ),
    );
  }
}