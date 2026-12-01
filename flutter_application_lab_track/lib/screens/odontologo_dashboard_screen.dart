
import 'package:flutter/material.dart';

import '../models/models.dart';
import '../state/app_state.dart';
import '../theme/app_colors.dart';

class OdontologoDashboardScreen extends StatefulWidget {
  final AppState appState;
  final UserModel user;

  const OdontologoDashboardScreen({
    super.key,
    required this.appState,
    required this.user,
  });

  @override
  State<OdontologoDashboardScreen> createState() =>
      _OdontologoDashboardScreenState();
}

class _OdontologoDashboardScreenState
    extends State<OdontologoDashboardScreen> {
  int selectedIndex = 0;
  OrderModel? selectedOrder;
  String searchText = '';

  final List<String> menuItems = [
    'Panel principal',
    'Mis pacientes',
    'Mis órdenes',
    'Seguimiento',
    'Notificaciones',
    'Mi perfil',
  ];

  final List<IconData> menuIcons = [
    Icons.dashboard_outlined,
    Icons.people_outline,
    Icons.assignment_outlined,
    Icons.timeline_outlined,
    Icons.notifications_none,
    Icons.person_outline,
  ];

  List<PatientModel> get doctorPatients {
    return widget.appState.patients
        .where((patient) => patient.doctorId == widget.user.id)
        .toList();
  }

  List<OrderModel> get doctorOrders {
    return widget.appState.orders
        .where((order) => order.doctorId == widget.user.id)
        .toList();
  }

  List<OrderModel> get activeOrders {
    return doctorOrders
        .where((order) =>
            order.status.toLowerCase() != 'finalizada' &&
            order.status.toLowerCase() != 'entregada')
        .toList();
  }

  List<OrderModel> get pendingOrders {
    return doctorOrders
        .where((order) =>
            order.status.toLowerCase().contains('revisión'))
        .toList();
  }

  List<OrderModel> get finishedOrders {
    return doctorOrders
        .where((order) =>
            order.status.toLowerCase() == 'finalizada' ||
            order.status.toLowerCase() == 'entregada')
        .toList();
  }

  PatientModel? patientForOrder(OrderModel order) {
    try {
      return widget.appState.patients
          .firstWhere((patient) => patient.id == order.patientId);
    } catch (_) {
      return null;
    }
  }

  void selectSection(int index) {
    setState(() {
      selectedIndex = index;

      if (index == 3 && selectedOrder == null && doctorOrders.isNotEmpty) {
        selectedOrder = doctorOrders.first;
      }
    });

    if (MediaQuery.of(context).size.width < 850) {
      Navigator.of(context).pop();
    }
  }

  void logout() {
    widget.appState.logout();
    Navigator.of(context).popUntil((route) => route.isFirst);
  }

  void showMessage(String message) {
    ScaffoldMessenger.of(context).showSnackBar(
      SnackBar(content: Text(message)),
    );
  }

  String formatDate(DateTime date) {
    final day = date.day.toString().padLeft(2, '0');
    final month = date.month.toString().padLeft(2, '0');
    return '$day/$month/${date.year}';
  }

  @override
  Widget build(BuildContext context) {
    return LayoutBuilder(
      builder: (context, constraints) {
        final isDesktop = constraints.maxWidth >= 850;

        return Scaffold(
          backgroundColor: const Color(0xFFF5F7FA),
          appBar: AppBar(
            automaticallyImplyLeading: !isDesktop,
            backgroundColor: Colors.white,
            elevation: 0,
            iconTheme: const IconThemeData(color: AppColors.navy),
            title: isDesktop
                ? null
                : const Text(
                    'Lab-Track',
                    style: TextStyle(
                      color: AppColors.navy,
                      fontWeight: FontWeight.bold,
                    ),
                  ),
            actions: [
              IconButton(
                tooltip: 'Cerrar sesión',
                onPressed: logout,
                icon: const Icon(
                  Icons.logout,
                  color: AppColors.navy,
                ),
              ),
              const SizedBox(width: 12),
            ],
          ),
          drawer: isDesktop
              ? null
              : Drawer(
                  backgroundColor: Colors.white,
                  child: SafeArea(
                    child: _buildSidebar(),
                  ),
                ),
          body: Row(
            children: [
              if (isDesktop)
                SizedBox(
                  width: 250,
                  child: _buildSidebar(),
                ),
              Expanded(
                child: _buildPage(isDesktop),
              ),
            ],
          ),
        );
      },
    );
  }

  Widget _buildSidebar() {
    return Container(
      color: Colors.white,
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Padding(
            padding: const EdgeInsets.all(24),
            child: Row(
              children: [
                Container(
                  width: 42,
                  height: 42,
                  decoration: BoxDecoration(
                    color: AppColors.navy,
                    borderRadius: BorderRadius.circular(12),
                  ),
                  alignment: Alignment.center,
                  child: const Text(
                    'LT',
                    style: TextStyle(
                      color: Colors.white,
                      fontWeight: FontWeight.bold,
                      fontSize: 18,
                    ),
                  ),
                ),
                const SizedBox(width: 12),
                const Expanded(
                  child: Text(
                    'Lab-Track',
                    style: TextStyle(
                      color: AppColors.navy,
                      fontSize: 19,
                      fontWeight: FontWeight.bold,
                    ),
                  ),
                ),
              ],
            ),
          ),
          const Divider(height: 1, color: Color(0xFFE4EAF2)),
          Padding(
            padding: const EdgeInsets.fromLTRB(20, 22, 20, 10),
            child: Text(
              'MENÚ PRINCIPAL',
              style: TextStyle(
                color: Colors.grey.shade500,
                fontSize: 11,
                fontWeight: FontWeight.bold,
                letterSpacing: 1,
              ),
            ),
          ),
          Expanded(
            child: ListView.builder(
              padding: const EdgeInsets.symmetric(horizontal: 12),
              itemCount: menuItems.length,
              itemBuilder: (context, index) {
                final selected = selectedIndex == index;

                return Padding(
                  padding: const EdgeInsets.only(bottom: 5),
                  child: ListTile(
                    selected: selected,
                    selectedTileColor: const Color(0xFFEFF4FF),
                    shape: RoundedRectangleBorder(
                      borderRadius: BorderRadius.circular(10),
                    ),
                    leading: Icon(
                      menuIcons[index],
                      color: selected
                          ? AppColors.navy
                          : Colors.blueGrey,
                    ),
                    title: Text(
                      menuItems[index],
                      style: TextStyle(
                        color: selected
                            ? AppColors.navy
                            : const Color(0xFF526178),
                        fontSize: 14,
                        fontWeight:
                            selected ? FontWeight.bold : FontWeight.normal,
                      ),
                    ),
                    onTap: () => selectSection(index),
                  ),
                );
              },
            ),
          ),
          const Divider(height: 1, color: Color(0xFFE4EAF2)),
          Padding(
            padding: const EdgeInsets.all(16),
            child: Row(
              children: [
                CircleAvatar(
                  backgroundColor: const Color(0xFFEFF4FF),
                  child: const Icon(
                    Icons.person_outline,
                    color: AppColors.navy,
                  ),
                ),
                const SizedBox(width: 10),
                Expanded(
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      Text(
                        widget.user.name,
                        maxLines: 1,
                        overflow: TextOverflow.ellipsis,
                        style: const TextStyle(
                          fontSize: 12,
                          fontWeight: FontWeight.bold,
                          color: AppColors.navy,
                        ),
                      ),
                      const Text(
                        'Odontólogo',
                        style: TextStyle(
                          color: Colors.black54,
                          fontSize: 11,
                        ),
                      ),
                    ],
                  ),
                ),
              ],
            ),
          ),
          Padding(
            padding: const EdgeInsets.fromLTRB(12, 0, 12, 16),
            child: ListTile(
              leading: const Icon(Icons.logout, color: Colors.red),
              title: const Text(
                'Cerrar sesión',
                style: TextStyle(color: Colors.red, fontSize: 14),
              ),
              onTap: logout,
            ),
          ),
        ],
      ),
    );
  }

  Widget _buildPage(bool isDesktop) {
    return SingleChildScrollView(
      padding: EdgeInsets.all(isDesktop ? 30 : 18),
      child: Center(
        child: ConstrainedBox(
          constraints: const BoxConstraints(maxWidth: 1250),
          child: _buildCurrentSection(),
        ),
      ),
    );
  }

  Widget _buildCurrentSection() {
    switch (selectedIndex) {
      case 0:
        return _buildDashboard();
      case 1:
        return _buildPatientsPage();
      case 2:
        return _buildOrdersPage();
      case 3:
        return _buildTrackingPage();
      case 4:
        return _buildNotificationsPage();
      case 5:
        return _buildProfilePage();
      default:
        return _buildDashboard();
    }
  }

  Widget _pageHeading(String title, String subtitle) {
    return Padding(
      padding: const EdgeInsets.only(bottom: 24),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Text(
            title,
            style: const TextStyle(
              color: AppColors.navy,
              fontSize: 25,
              fontWeight: FontWeight.bold,
            ),
          ),
          const SizedBox(height: 6),
          Text(
            subtitle,
            style: const TextStyle(
              color: Color(0xFF526178),
              fontSize: 14,
            ),
          ),
        ],
      ),
    );
  }

  Widget _buildDashboard() {
    return Column(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        _pageHeading(
          'Panel principal',
          'Bienvenido, ${widget.user.name}. Aquí tienes el resumen de tu actividad.',
        ),
        LayoutBuilder(
          builder: (context, constraints) {
            final columns = constraints.maxWidth > 850
                ? 4
                : constraints.maxWidth > 520
                    ? 2
                    : 1;

            final cards = [
              _SummaryCard(
                title: 'Mis pacientes',
                value: doctorPatients.length.toString(),
                icon: Icons.people_outline,
                color: const Color(0xFF2563EB),
              ),
              _SummaryCard(
                title: 'Órdenes activas',
                value: activeOrders.length.toString(),
                icon: Icons.assignment_outlined,
                color: const Color(0xFF08A6C7),
              ),
              _SummaryCard(
                title: 'Requieren revisión',
                value: pendingOrders.length.toString(),
                icon: Icons.rate_review_outlined,
                color: const Color(0xFFF59E0B),
              ),
              _SummaryCard(
                title: 'Finalizadas',
                value: finishedOrders.length.toString(),
                icon: Icons.check_circle_outline,
                color: const Color(0xFF22A06B),
              ),
            ];

            return GridView.count(
              crossAxisCount: columns,
              shrinkWrap: true,
              physics: const NeverScrollableScrollPhysics(),
              crossAxisSpacing: 14,
              mainAxisSpacing: 14,
              childAspectRatio: columns == 1 ? 3.2 : 1.8,
              children: cards,
            );
          },
        ),
        const SizedBox(height: 28),
        _sectionTitle('Órdenes recientes'),
        const SizedBox(height: 12),
        if (doctorOrders.isEmpty)
          const _EmptyContent(
            message: 'Todavía no tienes órdenes asignadas.',
            icon: Icons.assignment_outlined,
          )
        else
          ...doctorOrders.reversed.take(4).map(_orderCard),
        const SizedBox(height: 28),
        _sectionTitle('Mis pacientes'),
        const SizedBox(height: 12),
        if (doctorPatients.isEmpty)
          const _EmptyContent(
            message: 'Todavía no tienes pacientes asignados.',
            icon: Icons.people_outline,
          )
        else
          ...doctorPatients.take(4).map(_patientCard),
      ],
    );
  }

  Widget _sectionTitle(String title) {
    return Text(
      title,
      style: const TextStyle(
        color: AppColors.navy,
        fontSize: 18,
        fontWeight: FontWeight.bold,
      ),
    );
  }

  Widget _buildPatientsPage() {
    final filtered = doctorPatients.where((patient) {
      final query = searchText.toLowerCase();
      return patient.name.toLowerCase().contains(query) ||
          patient.document.toLowerCase().contains(query) ||
          patient.email.toLowerCase().contains(query);
    }).toList();

    return Column(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        _pageHeading(
          'Mis pacientes',
          'Consulta y administra los pacientes que tienes asignados.',
        ),
        Row(
          children: [
            Expanded(
              child: TextField(
                decoration: InputDecoration(
                  hintText: 'Buscar paciente...',
                  prefixIcon: const Icon(Icons.search),
                  filled: true,
                  fillColor: Colors.white,
                  border: OutlineInputBorder(
                    borderRadius: BorderRadius.circular(10),
                    borderSide: const BorderSide(
                      color: Color(0xFFE4EAF2),
                    ),
                  ),
                ),
                onChanged: (value) {
                  setState(() => searchText = value);
                },
              ),
            ),
            const SizedBox(width: 10),
            IconButton.filled(
              tooltip: 'Registrar paciente',
              onPressed: _showAddPatientDialog,
              icon: const Icon(Icons.person_add_alt_1),
              style: IconButton.styleFrom(
                backgroundColor: AppColors.navy,
                foregroundColor: Colors.white,
              ),
            ),
          ],
        ),
        const SizedBox(height: 20),
        if (filtered.isEmpty)
          const _EmptyContent(
            message: 'No se encontraron pacientes.',
            icon: Icons.person_search_outlined,
          )
        else
          ...filtered.map(_patientCard),
      ],
    );
  }

  Widget _patientCard(PatientModel patient) {
    final patientOrders = doctorOrders
        .where((order) => order.patientId == patient.id)
        .length;

    return Card(
      color: Colors.white,
      elevation: 0,
      margin: const EdgeInsets.only(bottom: 12),
      shape: RoundedRectangleBorder(
        borderRadius: BorderRadius.circular(13),
        side: const BorderSide(color: Color(0xFFE4EAF2)),
      ),
      child: Padding(
        padding: const EdgeInsets.all(16),
        child: Row(
          children: [
            CircleAvatar(
              backgroundColor: const Color(0xFFEFF4FF),
              child: Text(
                patient.name.isNotEmpty
                    ? patient.name[0].toUpperCase()
                    : 'P',
                style: const TextStyle(
                  color: AppColors.navy,
                  fontWeight: FontWeight.bold,
                ),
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
                      color: AppColors.navy,
                      fontWeight: FontWeight.bold,
                    ),
                  ),
                  const SizedBox(height: 5),
                  Text(
                    'Documento: ${patient.document}',
                    style: const TextStyle(
                      color: Colors.black54,
                      fontSize: 12,
                    ),
                  ),
                  Text(
                    patient.email,
                    style: const TextStyle(
                      color: Colors.black54,
                      fontSize: 12,
                    ),
                  ),
                  Text(
                    '$patientOrders órdenes registradas',
                    style: const TextStyle(
                      color: Color(0xFF2563EB),
                      fontSize: 12,
                    ),
                  ),
                ],
              ),
            ),
            const Icon(
              Icons.person_outline,
              color: AppColors.navy,
            ),
          ],
        ),
      ),
    );
  }

  // REGISTRO DE PACIENTES CORREGIDO
  Future<void> _showAddPatientDialog() async {
    final nameController = TextEditingController();
    final documentController = TextEditingController();
    final phoneController = TextEditingController();
    final emailController = TextEditingController();

    final formKey = GlobalKey<FormState>();

    try {
      final result = await showDialog<bool>(
        context: context,
        barrierDismissible: false,
        builder: (dialogContext) {
          return AlertDialog(
            title: const Text('Registrar paciente'),
            content: Form(
              key: formKey,
              child: SingleChildScrollView(
                child: Column(
                  mainAxisSize: MainAxisSize.min,
                  children: [
                    _dialogField(
                      nameController,
                      'Nombre completo',
                    ),
                    _dialogField(
                      documentController,
                      'Documento',
                    ),
                    _dialogField(
                      phoneController,
                      'Teléfono',
                      keyboardType: TextInputType.phone,
                    ),
                    _dialogField(
                      emailController,
                      'Correo electrónico',
                      keyboardType: TextInputType.emailAddress,
                    ),
                  ],
                ),
              ),
            ),
            actions: [
              TextButton(
                onPressed: () {
                  Navigator.of(dialogContext).pop(false);
                },
                child: const Text('Cancelar'),
              ),
              ElevatedButton(
                onPressed: () {
                  if (formKey.currentState?.validate() ?? false) {
                    Navigator.of(dialogContext).pop(true);
                  }
                },
                child: const Text('Guardar paciente'),
              ),
            ],
          );
        },
      );

      if (result != true) return;

      // Esperar a que termine el cierre de la ventana del formulario.
      await Future.delayed(const Duration(milliseconds: 350));

      if (!mounted) return;

      final patient = PatientModel(
        id: 'PAC-${DateTime.now().microsecondsSinceEpoch}',
        name: nameController.text.trim(),
        document: documentController.text.trim(),
        phone: phoneController.text.trim(),
        email: emailController.text.trim(),
        doctorId: widget.user.id,
        clinicId: doctorPatients.isNotEmpty
            ? doctorPatients.first.clinicId
            : '',
        createdAt: DateTime.now(),
      );

      widget.appState.addPatient(patient);

      if (!mounted) return;

      setState(() {});

      showMessage('Paciente registrado correctamente.');
    } finally {
      nameController.dispose();
      documentController.dispose();
      phoneController.dispose();
      emailController.dispose();
    }
  }

  Widget _dialogField(
    TextEditingController controller,
    String label, {
    TextInputType? keyboardType,
  }) {
    return Padding(
      padding: const EdgeInsets.only(bottom: 12),
      child: TextFormField(
        controller: controller,
        keyboardType: keyboardType,
        decoration: InputDecoration(
          labelText: label,
          border: const OutlineInputBorder(),
        ),
        validator: (value) {
          if (value == null || value.trim().isEmpty) {
            return 'Completa este campo';
          }
          return null;
        },
      ),
    );
  }

  Widget _buildOrdersPage() {
    return Column(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        _pageHeading(
          'Mis órdenes',
          'Consulta las órdenes de prótesis de tus pacientes.',
        ),
        Align(
          alignment: Alignment.centerRight,
          child: ElevatedButton.icon(
            onPressed: _showAddOrderDialog,
            icon: const Icon(Icons.add),
            label: const Text('Nueva orden'),
            style: ElevatedButton.styleFrom(
              backgroundColor: AppColors.navy,
              foregroundColor: Colors.white,
              padding: const EdgeInsets.symmetric(
                horizontal: 18,
                vertical: 14,
              ),
            ),
          ),
        ),
        const SizedBox(height: 18),
        if (doctorOrders.isEmpty)
          const _EmptyContent(
            message: 'No tienes órdenes registradas.',
            icon: Icons.assignment_outlined,
          )
        else
          ...doctorOrders.map(_orderCard),
      ],
    );
  }

  Widget _orderCard(OrderModel order) {
    final patient = patientForOrder(order);

    return Card(
      color: Colors.white,
      elevation: 0,
      margin: const EdgeInsets.only(bottom: 12),
      shape: RoundedRectangleBorder(
        borderRadius: BorderRadius.circular(13),
        side: const BorderSide(color: Color(0xFFE4EAF2)),
      ),
      child: Padding(
        padding: const EdgeInsets.all(16),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Row(
              children: [
                Expanded(
                  child: Text(
                    order.id,
                    style: const TextStyle(
                      color: AppColors.navy,
                      fontWeight: FontWeight.bold,
                    ),
                  ),
                ),
                _StatusBadge(status: order.status),
              ],
            ),
            const SizedBox(height: 12),
            Text(
              order.type,
              style: const TextStyle(
                fontSize: 16,
                fontWeight: FontWeight.bold,
              ),
            ),
            const SizedBox(height: 6),
            Text(
              'Paciente: ${patient?.name ?? 'No disponible'}',
              style: const TextStyle(color: Colors.black54),
            ),
            const SizedBox(height: 6),
            Text(
              'Etapa: ${order.stage}',
              style: const TextStyle(color: Colors.black54),
            ),
            const SizedBox(height: 12),
            ClipRRect(
              borderRadius: BorderRadius.circular(10),
              child: LinearProgressIndicator(
                value: (order.progress / 100).clamp(0.0, 1.0).toDouble(),
                minHeight: 7,
                backgroundColor: const Color(0xFFE8EDF4),
                color: AppColors.navy,
              ),
            ),
            const SizedBox(height: 6),
            Text(
              '${order.progress.toStringAsFixed(0)}% de progreso',
              style: const TextStyle(
                color: Colors.black54,
                fontSize: 12,
              ),
            ),
            const SizedBox(height: 12),
            Row(
              children: [
                const Icon(
                  Icons.calendar_today_outlined,
                  size: 15,
                  color: Colors.black54,
                ),
                const SizedBox(width: 6),
                Text(
                  'Entrega: ${formatDate(order.delivery)}',
                  style: const TextStyle(
                    color: Colors.black54,
                    fontSize: 12,
                  ),
                ),
                const Spacer(),
                TextButton(
                  onPressed: () {
                    setState(() {
                      selectedOrder = order;
                      selectedIndex = 3;
                    });
                  },
                  child: const Text('Ver seguimiento'),
                ),
              ],
            ),
          ],
        ),
      ),
    );
  }

  Future<void> _showAddOrderDialog() async {
    if (doctorPatients.isEmpty) {
      showMessage('Primero debes registrar un paciente.');
      return;
    }

    PatientModel selectedPatient = doctorPatients.first;
    String selectedType = 'Corona dental';

    final descriptionController = TextEditingController();
    final formKey = GlobalKey<FormState>();

    try {
      final result = await showDialog<bool>(
        context: context,
        builder: (dialogContext) {
          return StatefulBuilder(
            builder: (context, setDialogState) {
              return AlertDialog(
                title: const Text('Crear nueva orden'),
                content: Form(
                  key: formKey,
                  child: SingleChildScrollView(
                    child: Column(
                      mainAxisSize: MainAxisSize.min,
                      children: [
                        DropdownButtonFormField<PatientModel>(
                          initialValue: selectedPatient,
                          decoration: const InputDecoration(
                            labelText: 'Paciente',
                            border: OutlineInputBorder(),
                          ),
                          items: doctorPatients.map((patient) {
                            return DropdownMenuItem(
                              value: patient,
                              child: Text(patient.name),
                            );
                          }).toList(),
                          onChanged: (value) {
                            if (value != null) {
                              setDialogState(() {
                                selectedPatient = value;
                              });
                            }
                          },
                        ),
                        const SizedBox(height: 14),
                        DropdownButtonFormField<String>(
                          initialValue: selectedType,
                          decoration: const InputDecoration(
                            labelText: 'Tipo de prótesis',
                            border: OutlineInputBorder(),
                          ),
                          items: const [
                            'Corona dental',
                            'Prótesis parcial removible',
                            'Puente dental',
                            'Corona sobre implante',
                          ].map((type) {
                            return DropdownMenuItem(
                              value: type,
                              child: Text(type),
                            );
                          }).toList(),
                          onChanged: (value) {
                            if (value != null) {
                              setDialogState(() {
                                selectedType = value;
                              });
                            }
                          },
                        ),
                        const SizedBox(height: 14),
                        TextFormField(
                          controller: descriptionController,
                          maxLines: 3,
                          decoration: const InputDecoration(
                            labelText: 'Descripción de la orden',
                            border: OutlineInputBorder(),
                          ),
                          validator: (value) {
                            if (value == null || value.trim().isEmpty) {
                              return 'Escribe una descripción';
                            }
                            return null;
                          },
                        ),
                      ],
                    ),
                  ),
                ),
                actions: [
                  TextButton(
                    onPressed: () {
                      Navigator.of(dialogContext).pop(false);
                    },
                    child: const Text('Cancelar'),
                  ),
                  ElevatedButton(
                    onPressed: () {
                      if (formKey.currentState?.validate() ?? false) {
                        Navigator.of(dialogContext).pop(true);
                      }
                    },
                    child: const Text('Crear orden'),
                  ),
                ],
              );
            },
          );
        },
      );

      if (result != true) return;

      await Future.delayed(const Duration(milliseconds: 350));

      if (!mounted) return;

      final now = DateTime.now();

      final order = OrderModel(
        id: 'LT-${now.microsecondsSinceEpoch}',
        patientId: selectedPatient.id,
        doctorId: widget.user.id,
        clinicId: selectedPatient.clinicId,
        type: selectedType,
        description: descriptionController.text.trim(),
        createdAt: now,
        delivery: now.add(const Duration(days: 20)),
        status: 'En proceso',
        stage: 'Solicitud registrada',
        progress: 10,
        observations: 'Orden creada por el odontólogo.',
        incomplete: false,
        history: [
          OrderHistoryModel(
            date: now,
            user: widget.user.name,
            role: 'Odontólogo',
            action: 'Creación de orden',
            from: '',
            to: 'Solicitud registrada',
            note: 'Se registró una nueva orden de prótesis.',
          ),
        ],
      );

      widget.appState.addOrder(order);

      if (!mounted) return;

      setState(() {
        selectedOrder = order;
      });

      showMessage('Orden creada correctamente.');
    } finally {
      descriptionController.dispose();
    }
  }

  Widget _buildTrackingPage() {
    if (doctorOrders.isEmpty) {
      return Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          _pageHeading(
            'Seguimiento',
            'Consulta el avance y el historial de tus órdenes.',
          ),
          const _EmptyContent(
            message: 'No hay órdenes para consultar.',
            icon: Icons.timeline_outlined,
          ),
        ],
      );
    }

    final currentOrder = doctorOrders.any(
      (order) => order.id == selectedOrder?.id,
    )
        ? selectedOrder!
        : doctorOrders.first;

    final patient = patientForOrder(currentOrder);

    return Column(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        _pageHeading(
          'Seguimiento de órdenes',
          'Consulta el estado y la trazabilidad de cada prótesis.',
        ),
        DropdownButtonFormField<OrderModel>(
          initialValue: currentOrder,
          decoration: InputDecoration(
            labelText: 'Seleccionar orden',
            filled: true,
            fillColor: Colors.white,
            border: OutlineInputBorder(
              borderRadius: BorderRadius.circular(10),
            ),
          ),
          items: doctorOrders.map((order) {
            return DropdownMenuItem(
              value: order,
              child: Text('${order.id} · ${order.type}'),
            );
          }).toList(),
          onChanged: (value) {
            if (value != null) {
              setState(() => selectedOrder = value);
            }
          },
        ),
        const SizedBox(height: 20),
        _Panel(
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              Text(
                currentOrder.id,
                style: const TextStyle(
                  color: AppColors.navy,
                  fontSize: 20,
                  fontWeight: FontWeight.bold,
                ),
              ),
              const SizedBox(height: 8),
              Text('Paciente: ${patient?.name ?? 'No disponible'}'),
              Text('Tipo: ${currentOrder.type}'),
              Text('Estado: ${currentOrder.status}'),
              Text('Etapa actual: ${currentOrder.stage}'),
              const SizedBox(height: 16),
              LinearProgressIndicator(
                value: (currentOrder.progress / 100).clamp(0.0, 1.0).toDouble(),
                minHeight: 9,
                backgroundColor: const Color(0xFFE8EDF4),
                color: AppColors.navy,
              ),
              const SizedBox(height: 8),
              Text('${currentOrder.progress.toStringAsFixed(0)}% completado'),
              const SizedBox(height: 12),
              Text(currentOrder.description),
              const SizedBox(height: 8),
              Text(
                'Entrega estimada: ${formatDate(currentOrder.delivery)}',
                style: const TextStyle(color: Colors.black54),
              ),
            ],
          ),
        ),
        const SizedBox(height: 24),
        _sectionTitle('Historial de la orden'),
        const SizedBox(height: 12),
        if (currentOrder.history.isEmpty)
          const _EmptyContent(
            message: 'Esta orden todavía no tiene movimientos registrados.',
            icon: Icons.history,
          )
        else
          ...currentOrder.history.reversed.map((item) {
            return _HistoryItem(
              date: formatDate(item.date),
              title: item.action,
              subtitle: item.note,
              user: item.user,
              stage: item.to,
            );
          }),
      ],
    );
  }

  Widget _buildNotificationsPage() {
    final history = doctorOrders
        .expand((order) => order.history.map((item) {
              return MapEntry(order, item);
            }))
        .toList()
      ..sort((a, b) => b.value.date.compareTo(a.value.date));

    return Column(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        _pageHeading(
          'Notificaciones',
          'Novedades y movimientos recientes de tus órdenes.',
        ),
        if (history.isEmpty)
          const _EmptyContent(
            message: 'No tienes novedades registradas.',
            icon: Icons.notifications_none,
          )
        else
          ...history.map((entry) {
            return _HistoryItem(
              date: formatDate(entry.value.date),
              title: '${entry.key.id} · ${entry.value.action}',
              subtitle: entry.value.note,
              user: entry.value.user,
              stage: entry.value.to,
            );
          }),
      ],
    );
  }

  Widget _buildProfilePage() {
    return Column(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        _pageHeading(
          'Mi perfil',
          'Información de tu cuenta profesional.',
        ),
        _Panel(
          child: Column(
            children: [
              const CircleAvatar(
                radius: 42,
                backgroundColor: Color(0xFFEFF4FF),
                child: Icon(
                  Icons.person_outline,
                  color: AppColors.navy,
                  size: 42,
                ),
              ),
              const SizedBox(height: 16),
              Text(
                widget.user.name,
                textAlign: TextAlign.center,
                style: const TextStyle(
                  color: AppColors.navy,
                  fontSize: 21,
                  fontWeight: FontWeight.bold,
                ),
              ),
              const SizedBox(height: 5),
              const Text(
                'Odontólogo',
                style: TextStyle(color: Colors.black54),
              ),
              const SizedBox(height: 24),
              _ProfileRow(
                icon: Icons.badge_outlined,
                label: 'Identificación',
                value: widget.user.id,
              ),
              _ProfileRow(
                icon: Icons.email_outlined,
                label: 'Correo electrónico',
                value: widget.user.email,
              ),
              _ProfileRow(
                icon: Icons.phone_outlined,
                label: 'Teléfono',
                value: widget.user.phone ?? 'No registrado',
              ),
              _ProfileRow(
                icon: Icons.medical_services_outlined,
                label: 'Especialidad',
                value: widget.user.specialty ?? 'No registrada',
              ),
              _ProfileRow(
                icon: Icons.assignment_ind_outlined,
                label: 'Registro profesional',
                value: widget.user.registration ?? 'No registrado',
              ),
            ],
          ),
        ),
      ],
    );
  }
}

class _SummaryCard extends StatelessWidget {
  final String title;
  final String value;
  final IconData icon;
  final Color color;

  const _SummaryCard({
    required this.title,
    required this.value,
    required this.icon,
    required this.color,
  });

  @override
  Widget build(BuildContext context) {
    return Container(
      padding: const EdgeInsets.all(18),
      decoration: BoxDecoration(
        color: Colors.white,
        borderRadius: BorderRadius.circular(14),
        border: Border.all(color: const Color(0xFFE4EAF2)),
      ),
      child: Row(
        children: [
          Container(
            width: 45,
            height: 45,
            decoration: BoxDecoration(
              color: color.withValues(alpha: 0.10),
              borderRadius: BorderRadius.circular(12),
            ),
            child: Icon(icon, color: color),
          ),
          const SizedBox(width: 12),
          Expanded(
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Text(
                  value,
                  style: const TextStyle(
                    color: AppColors.navy,
                    fontSize: 23,
                    fontWeight: FontWeight.bold,
                  ),
                ),
                Text(
                  title,
                  style: const TextStyle(
                    color: Colors.black54,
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
}

class _Panel extends StatelessWidget {
  final Widget child;

  const _Panel({required this.child});

  @override
  Widget build(BuildContext context) {
    return Container(
      width: double.infinity,
      padding: const EdgeInsets.all(22),
      decoration: BoxDecoration(
        color: Colors.white,
        borderRadius: BorderRadius.circular(14),
        border: Border.all(color: const Color(0xFFE4EAF2)),
      ),
      child: child,
    );
  }
}

class _StatusBadge extends StatelessWidget {
  final String status;

  const _StatusBadge({required this.status});

  @override
  Widget build(BuildContext context) {
    Color color = const Color(0xFF2563EB);

    if (status.toLowerCase().contains('finalizada') ||
        status.toLowerCase().contains('entregada')) {
      color = const Color(0xFF22A06B);
    } else if (status.toLowerCase().contains('revisión')) {
      color = const Color(0xFFF59E0B);
    }

    return Container(
      padding: const EdgeInsets.symmetric(
        horizontal: 10,
        vertical: 6,
      ),
      decoration: BoxDecoration(
        color: color.withValues(alpha: 0.10),
        borderRadius: BorderRadius.circular(20),
      ),
      child: Text(
        status,
        style: TextStyle(
          color: color,
          fontSize: 11,
          fontWeight: FontWeight.bold,
        ),
      ),
    );
  }
}

class _EmptyContent extends StatelessWidget {
  final String message;
  final IconData icon;

  const _EmptyContent({
    required this.message,
    required this.icon,
  });

  @override
  Widget build(BuildContext context) {
    return Container(
      width: double.infinity,
      padding: const EdgeInsets.all(30),
      decoration: BoxDecoration(
        color: Colors.white,
        borderRadius: BorderRadius.circular(14),
        border: Border.all(color: const Color(0xFFE4EAF2)),
      ),
      child: Column(
        children: [
          Icon(icon, size: 38, color: Colors.blueGrey),
          const SizedBox(height: 12),
          Text(
            message,
            textAlign: TextAlign.center,
            style: const TextStyle(color: Colors.black54),
          ),
        ],
      ),
    );
  }
}

class _HistoryItem extends StatelessWidget {
  final String date;
  final String title;
  final String subtitle;
  final String user;
  final String stage;

  const _HistoryItem({
    required this.date,
    required this.title,
    required this.subtitle,
    required this.user,
    required this.stage,
  });

  @override
  Widget build(BuildContext context) {
    return Container(
      margin: const EdgeInsets.only(bottom: 12),
      padding: const EdgeInsets.all(16),
      decoration: BoxDecoration(
        color: Colors.white,
        borderRadius: BorderRadius.circular(12),
        border: Border.all(color: const Color(0xFFE4EAF2)),
      ),
      child: Row(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          const Icon(
            Icons.history,
            color: AppColors.navy,
            size: 22,
          ),
          const SizedBox(width: 12),
          Expanded(
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Text(
                  title,
                  style: const TextStyle(
                    color: AppColors.navy,
                    fontWeight: FontWeight.bold,
                  ),
                ),
                const SizedBox(height: 5),
                Text(
                  subtitle,
                  style: const TextStyle(
                    color: Colors.black54,
                    fontSize: 13,
                  ),
                ),
                const SizedBox(height: 6),
                Text(
                  'Etapa: $stage',
                  style: const TextStyle(fontSize: 12),
                ),
                Text(
                  '$user · $date',
                  style: const TextStyle(
                    color: Colors.black45,
                    fontSize: 11,
                  ),
                ),
              ],
            ),
          ),
        ],
      ),
    );
  }
}

class _ProfileRow extends StatelessWidget {
  final IconData icon;
  final String label;
  final String value;

  const _ProfileRow({
    required this.icon,
    required this.label,
    required this.value,
  });

  @override
  Widget build(BuildContext context) {
    return Padding(
      padding: const EdgeInsets.symmetric(vertical: 12),
      child: Row(
        children: [
          Icon(icon, color: AppColors.navy, size: 20),
          const SizedBox(width: 12),
          Expanded(
            child: Text(
              label,
              style: const TextStyle(
                color: Colors.black54,
                fontSize: 13,
              ),
            ),
          ),
          Flexible(
            child: Text(
              value,
              textAlign: TextAlign.right,
              style: const TextStyle(
                color: AppColors.navy,
                fontWeight: FontWeight.w600,
                fontSize: 13,
              ),
            ),
          ),
        ],
      ),
    );
  }
}
