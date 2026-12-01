
import 'package:flutter/material.dart';

import '../models/models.dart';
import '../state/app_state.dart';
import '../theme/app_colors.dart';
import '../widgets/app_logo.dart';

class PatientDashboardScreen extends StatefulWidget {
  final AppState appState;
  final UserModel user;

  const PatientDashboardScreen({
    super.key,
    required this.appState,
    required this.user,
  });

  @override
  State<PatientDashboardScreen> createState() =>
      _PatientDashboardScreenState();
}

class _PatientDashboardScreenState
    extends State<PatientDashboardScreen> {
  int selectedIndex = 0;
  OrderModel? selectedOrder;

  UserModel get user => widget.user;
  AppState get appState => widget.appState;

  PatientModel? get patient {
    for (final item in appState.patients) {
      if (item.userId == user.id) return item;
    }
    return null;
  }

  List<OrderModel> get patientOrders {
    final currentPatient = patient;
    if (currentPatient == null) return [];

    return appState.orders
        .where((order) => order.patientId == currentPatient.id)
        .toList();
  }

  OrderModel? get mainOrder =>
      patientOrders.isEmpty ? null : patientOrders.first;

  final List<_MenuOption> menuOptions = const [
    _MenuOption('Panel principal', Icons.dashboard_outlined),
    _MenuOption('Mis prótesis', Icons.medical_services_outlined),
    _MenuOption('Seguimiento', Icons.track_changes_outlined),
    _MenuOption('Notificaciones', Icons.notifications_none),
    _MenuOption('Mi perfil', Icons.person_outline),
  ];

  void _selectSection(int index) {
    setState(() {
      selectedIndex = index;
      if (index == 2 && selectedOrder == null) {
        selectedOrder = mainOrder;
      }
    });

    if (Scaffold.of(context).isDrawerOpen) {
      Navigator.of(context).pop();
    }
  }

  void _logout() {
    appState.logout();

    // Regresa a la pantalla de inicio de sesión que sigue abierta.
    Navigator.of(context).popUntil((route) => route.isFirst);
  }

  @override
  Widget build(BuildContext context) {
    return LayoutBuilder(
      builder: (context, constraints) {
        final isDesktop = constraints.maxWidth >= 1000;

        return Scaffold(
          backgroundColor: const Color(0xFFF5F7FA),
          appBar: AppBar(
            backgroundColor: Colors.white,
            elevation: 0,
            automaticallyImplyLeading: !isDesktop,
            titleSpacing: isDesktop ? 24 : 12,
            // En escritorio el nombre está en el menú lateral.
            // En móvil aparece aquí porque el menú es desplegable.
            title: isDesktop
                ? null
                : Row(
                    children: [
                      SizedBox(
                        width: 42,
                        height: 42,
                        child: FittedBox(
                          child: const AppLogo(),
                        ),
                      ),
                      const SizedBox(width: 12),
                      const Text(
                        'Lab-Track',
                        style: TextStyle(
                          color: AppColors.navy,
                          fontSize: 20,
                          fontWeight: FontWeight.bold,
                        ),
                      ),
                    ],
                  ),
            actions: [
              IconButton(
                tooltip: 'Notificaciones',
                icon: const Icon(
                  Icons.notifications_none,
                  color: AppColors.navy,
                ),
                onPressed: () => _selectSection(3),
              ),
              Padding(
                padding: const EdgeInsets.only(right: 12),
                child: PopupMenuButton<String>(
                  icon: const Icon(
                    Icons.account_circle_outlined,
                    color: AppColors.navy,
                  ),
                  onSelected: (value) {
                    if (value == 'profile') {
                      _selectSection(4);
                    } else if (value == 'logout') {
                      _logout();
                    }
                  },
                  itemBuilder: (context) => const [
                    PopupMenuItem(
                      value: 'profile',
                      child: Text('Mi perfil'),
                    ),
                    PopupMenuItem(
                      value: 'logout',
                      child: Text('Cerrar sesión'),
                    ),
                  ],
                ),
              ),
            ],
          ),
          drawer: isDesktop
              ? null
              : Drawer(
                  backgroundColor: Colors.white,
                  child: _buildSidebar(showBranding: false),
                ),
          body: Row(
            children: [
              if (isDesktop)
                SizedBox(
                  width: 250,
                  child: _buildSidebar(),
                ),
              Expanded(child: _buildCurrentPage()),
            ],
          ),
        );
      },
    );
  }

  Widget _buildSidebar({bool showBranding = true}) {
    return Container(
      color: Colors.white,
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          if (showBranding)
            Padding(
              padding: const EdgeInsets.fromLTRB(22, 26, 22, 24),
              child: Row(
                children: [
                  SizedBox(
                    width: 42,
                    height: 42,
                    child: FittedBox(
                      child: const AppLogo(),
                    ),
                  ),
                  const SizedBox(width: 10),
                  const Expanded(
                    child: Text(
                      'Lab-Track',
                      style: TextStyle(
                        color: AppColors.navy,
                        fontSize: 18,
                        fontWeight: FontWeight.bold,
                      ),
                    ),
                  ),
                ],
              ),
            ),
          if (!showBranding) const SizedBox(height: 24),
          const Padding(
            padding: EdgeInsets.symmetric(horizontal: 22),
            child: Text(
              'MENÚ PRINCIPAL',
              style: TextStyle(
                color: Colors.black45,
                fontSize: 11,
                fontWeight: FontWeight.bold,
                letterSpacing: 1,
              ),
            ),
          ),
          const SizedBox(height: 12),
          ...List.generate(menuOptions.length, (index) {
            final option = menuOptions[index];
            final isSelected = selectedIndex == index;

            return Padding(
              padding: const EdgeInsets.symmetric(
                horizontal: 12,
                vertical: 3,
              ),
              child: ListTile(
                selected: isSelected,
                selectedTileColor: const Color(0xFFE8F0FF),
                shape: RoundedRectangleBorder(
                  borderRadius: BorderRadius.circular(10),
                ),
                leading: Icon(
                  option.icon,
                  color: isSelected
                      ? AppColors.navy
                      : Colors.black54,
                ),
                title: Text(
                  option.title,
                  style: TextStyle(
                    color: isSelected
                        ? AppColors.navy
                        : Colors.black87,
                    fontWeight: isSelected
                        ? FontWeight.bold
                        : FontWeight.normal,
                    fontSize: 14,
                  ),
                ),
                onTap: () => _selectSection(index),
              ),
            );
          }),
          const Spacer(),
          const Divider(height: 1),
          Padding(
            padding: const EdgeInsets.all(12),
            child: ListTile(
              leading: const Icon(
                Icons.logout,
                color: Colors.redAccent,
              ),
              title: const Text(
                'Cerrar sesión',
                style: TextStyle(
                  color: Colors.redAccent,
                  fontSize: 14,
                ),
              ),
              onTap: _logout,
            ),
          ),
        ],
      ),
    );
  }

  Widget _buildCurrentPage() {
    switch (selectedIndex) {
      case 1:
        return _buildOrdersPage();
      case 2:
        return _buildTrackingPage();
      case 3:
        return _buildNotificationsPage();
      case 4:
        return _buildProfilePage();
      default:
        return _buildDashboardPage();
    }
  }

  Widget _pageContainer(Widget child) {
    return SafeArea(
      child: SingleChildScrollView(
        padding: const EdgeInsets.all(24),
        child: Center(
          child: ConstrainedBox(
            constraints: const BoxConstraints(maxWidth: 1200),
            child: child,
          ),
        ),
      ),
    );
  }

  Widget _buildDashboardPage() {
    final orders = patientOrders;
    final activeOrders = orders.where((order) =>
        order.status != 'Finalizada' &&
        order.status != 'Entregada').length;
    final finishedOrders = orders.where((order) =>
        order.status == 'Finalizada' ||
        order.status == 'Entregada').length;
    final order = mainOrder;

    return _pageContainer(
      Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          _buildHeader(),
          const SizedBox(height: 24),
          _buildSummary(
            activeOrders: activeOrders,
            finishedOrders: finishedOrders,
            nextDelivery: order?.delivery,
          ),
          const SizedBox(height: 28),
          if (order != null)
            _buildMainOrder(order)
          else
            _buildEmptyState(),
          const SizedBox(height: 28),
          LayoutBuilder(
            builder: (context, constraints) {
              if (constraints.maxWidth >= 850) {
                return Row(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    Expanded(child: _buildOrders(orders)),
                    const SizedBox(width: 20),
                    Expanded(child: _buildActivity(orders)),
                  ],
                );
              }

              return Column(
                children: [
                  _buildOrders(orders),
                  const SizedBox(height: 20),
                  _buildActivity(orders),
                ],
              );
            },
          ),
        ],
      ),
    );
  }

  Widget _buildHeader() {
    final firstName = user.name.split(' ').first;

    return Column(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        const Text(
          'Mi seguimiento',
          style: TextStyle(
            color: AppColors.navy,
            fontSize: 14,
            fontWeight: FontWeight.w600,
          ),
        ),
        const SizedBox(height: 6),
        Text(
          'Hola, $firstName',
          style: const TextStyle(
            color: AppColors.navy,
            fontSize: 32,
            fontWeight: FontWeight.bold,
          ),
        ),
        const SizedBox(height: 8),
        const Text(
          'Consulta el avance de tus prótesis y las actualizaciones autorizadas.',
          style: TextStyle(
            color: Colors.black54,
            fontSize: 16,
          ),
        ),
      ],
    );
  }

  Widget _buildSummary({
    required int activeOrders,
    required int finishedOrders,
    required DateTime? nextDelivery,
  }) {
    return LayoutBuilder(
      builder: (context, constraints) {
        final width = constraints.maxWidth;
        final itemWidth = width >= 900
            ? (width - 48) / 3
            : width >= 600
                ? (width - 24) / 2
                : width;

        return Wrap(
          spacing: 24,
          runSpacing: 16,
          children: [
            SizedBox(
              width: itemWidth,
              child: _SummaryCard(
                icon: Icons.pending_actions_outlined,
                title: 'Órdenes activas',
                value: activeOrders.toString(),
                description: 'Prótesis en proceso',
              ),
            ),
            SizedBox(
              width: itemWidth,
              child: _SummaryCard(
                icon: Icons.check_circle_outline,
                title: 'Finalizadas',
                value: finishedOrders.toString(),
                description: 'Procesos completados',
              ),
            ),
            SizedBox(
              width: itemWidth,
              child: _SummaryCard(
                icon: Icons.calendar_today_outlined,
                title: 'Próxima entrega',
                value: nextDelivery != null
                    ? _formatDate(nextDelivery)
                    : 'Sin definir',
                description: 'Fecha estimada',
              ),
            ),
          ],
        );
      },
    );
  }

  Widget _buildMainOrder(OrderModel order) {
    return Container(
      width: double.infinity,
      padding: const EdgeInsets.all(28),
      decoration: BoxDecoration(
        color: Colors.white,
        borderRadius: BorderRadius.circular(18),
        border: Border.all(color: const Color(0xFFE3E8EF)),
        boxShadow: [
          BoxShadow(
            color: Colors.black.withValues(alpha: 0.04),
            blurRadius: 18,
            offset: const Offset(0, 6),
          ),
        ],
      ),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          _StatusBadge(status: order.status),
          const SizedBox(height: 18),
          Text(
            '${order.type} · ${order.id}',
            style: const TextStyle(
              color: AppColors.navy,
              fontSize: 23,
              fontWeight: FontWeight.bold,
            ),
          ),
          const SizedBox(height: 10),
          Text(
            order.observations,
            style: const TextStyle(
              color: Colors.black54,
              fontSize: 15,
            ),
          ),
          const SizedBox(height: 26),
          Row(
            mainAxisAlignment: MainAxisAlignment.spaceBetween,
            children: [
              const Flexible(
                child: Text(
                  'Avance según etapas confirmadas',
                  style: TextStyle(fontWeight: FontWeight.w600),
                ),
              ),
              Text(
                '${order.progress.toInt()}%',
                style: const TextStyle(
                  color: AppColors.navy,
                  fontWeight: FontWeight.bold,
                  fontSize: 18,
                ),
              ),
            ],
          ),
          const SizedBox(height: 10),
          ClipRRect(
            borderRadius: BorderRadius.circular(20),
            child: LinearProgressIndicator(
              value: (order.progress / 100).clamp(0.0, 1.0),
              minHeight: 10,
              backgroundColor: const Color(0xFFE8EDF3),
              valueColor: const AlwaysStoppedAnimation<Color>(
                AppColors.navy,
              ),
            ),
          ),
          const SizedBox(height: 28),
          _PhaseStrip(order: order),
          const SizedBox(height: 24),
          ElevatedButton(
            onPressed: () {
              setState(() {
                selectedOrder = order;
                selectedIndex = 2;
              });
            },
            style: ElevatedButton.styleFrom(
              backgroundColor: AppColors.navy,
              foregroundColor: Colors.white,
              elevation: 0,
              padding: const EdgeInsets.symmetric(
                horizontal: 24,
                vertical: 16,
              ),
              shape: RoundedRectangleBorder(
                borderRadius: BorderRadius.circular(10),
              ),
            ),
            child: const Text(
              'Ver seguimiento completo',
              style: TextStyle(fontWeight: FontWeight.w600),
            ),
          ),
        ],
      ),
    );
  }

  Widget _buildOrders(List<OrderModel> orders) {
    return _Panel(
      title: 'Mis prótesis',
      subtitle: 'Órdenes asociadas exclusivamente a tu cuenta',
      child: orders.isEmpty
          ? const _EmptyContent(
              icon: Icons.medical_services_outlined,
              title: 'Sin órdenes',
              message: 'No hay registros disponibles.',
            )
          : Column(
              children: orders.map((order) {
                return Padding(
                  padding: const EdgeInsets.only(bottom: 14),
                  child: _OrderCard(
                    order: order,
                    onTap: () {
                      setState(() {
                        selectedOrder = order;
                        selectedIndex = 2;
                      });
                    },
                  ),
                );
              }).toList(),
            ),
    );
  }

  Widget _buildActivity(List<OrderModel> orders) {
    final activities = <OrderHistoryModel>[];

    for (final order in orders) {
      activities.addAll(order.history);
    }

    activities.sort((a, b) => b.date.compareTo(a.date));

    return _Panel(
      title: 'Últimas novedades',
      subtitle: 'Movimientos autorizados',
      child: activities.isEmpty
          ? const _EmptyContent(
              icon: Icons.history,
              title: 'Sin movimientos',
              message: 'No hay movimientos registrados.',
            )
          : Column(
              children: activities.take(4).map((activity) {
                return _ActivityItem(activity: activity);
              }).toList(),
            ),
    );
  }

  Widget _buildOrdersPage() {
    return _pageContainer(
      Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          const _PageHeading(
            title: 'Mis prótesis',
            subtitle: 'Consulta todas las órdenes asociadas a tu cuenta.',
          ),
          const SizedBox(height: 24),
          _buildOrders(patientOrders),
        ],
      ),
    );
  }

  Widget _buildTrackingPage() {
    final order = selectedOrder ?? mainOrder;

    return _pageContainer(
      Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          const _PageHeading(
            title: 'Seguimiento',
            subtitle: 'Consulta el avance y las etapas de tus prótesis.',
          ),
          const SizedBox(height: 24),
          if (patientOrders.isEmpty)
            _buildEmptyState()
          else ...[
            if (patientOrders.length > 1)
              Padding(
                padding: const EdgeInsets.only(bottom: 20),
                child: DropdownButtonFormField<String>(
                  initialValue: order?.id,
                  decoration: const InputDecoration(
                    labelText: 'Selecciona una orden',
                    border: OutlineInputBorder(),
                    filled: true,
                    fillColor: Colors.white,
                  ),
                  items: patientOrders.map((item) {
                    return DropdownMenuItem(
                      value: item.id,
                      child: Text('${item.id} · ${item.type}'),
                    );
                  }).toList(),
                  onChanged: (value) {
                    if (value == null) return;
                    setState(() {
                      selectedOrder = patientOrders.firstWhere(
                        (item) => item.id == value,
                      );
                    });
                  },
                ),
              ),
            if (order != null) _buildMainOrder(order),
            if (order != null) ...[
              const SizedBox(height: 24),
              _Panel(
                title: 'Descripción de la orden',
                subtitle: order.id,
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    Text(order.description),
                    const SizedBox(height: 16),
                    Text(
                      'Etapa actual: ${order.stage}',
                      style: const TextStyle(fontWeight: FontWeight.bold),
                    ),
                    const SizedBox(height: 8),
                    Text(
                      'Entrega estimada: ${_formatDate(order.delivery)}',
                    ),
                  ],
                ),
              ),
              const SizedBox(height: 24),
              _Panel(
                title: 'Historial de la orden',
                subtitle: 'Movimientos registrados',
                child: order.history.isEmpty
                    ? const _EmptyContent(
                        icon: Icons.history,
                        title: 'Sin movimientos',
                        message: 'Esta orden aún no tiene historial.',
                      )
                    : Column(
                        children: order.history.map((activity) {
                          return _ActivityItem(activity: activity);
                        }).toList(),
                      ),
              ),
            ],
          ],
        ],
      ),
    );
  }

  Widget _buildNotificationsPage() {
    final activities = <OrderHistoryModel>[];

    for (final order in patientOrders) {
      activities.addAll(order.history);
    }

    activities.sort((a, b) => b.date.compareTo(a.date));

    return _pageContainer(
      Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          const _PageHeading(
            title: 'Notificaciones',
            subtitle: 'Consulta las novedades registradas en tus órdenes.',
          ),
          const SizedBox(height: 24),
          _Panel(
            title: 'Actividad reciente',
            subtitle: 'Actualizaciones de tus prótesis',
            child: activities.isEmpty
                ? const _EmptyContent(
                    icon: Icons.notifications_none,
                    title: 'Sin novedades',
                    message: 'Cuando existan actualizaciones aparecerán aquí.',
                  )
                : Column(
                    children: activities.map((activity) {
                      return _ActivityItem(activity: activity);
                    }).toList(),
                  ),
          ),
        ],
      ),
    );
  }

  Widget _buildProfilePage() {
    final currentPatient = patient;

    return _pageContainer(
      Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          const _PageHeading(
            title: 'Mi perfil',
            subtitle: 'Consulta la información de tu cuenta.',
          ),
          const SizedBox(height: 24),
          _Panel(
            title: 'Información personal',
            subtitle: 'Datos asociados a tu cuenta Lab-Track',
            child: Column(
              children: [
                const CircleAvatar(
                  radius: 38,
                  backgroundColor: Color(0xFFE8F0FF),
                  child: Icon(
                    Icons.person_outline,
                    color: AppColors.navy,
                    size: 42,
                  ),
                ),
                const SizedBox(height: 20),
                _ProfileRow(label: 'Nombre completo', value: user.name),
                _ProfileRow(label: 'Correo electrónico', value: user.email),
                _ProfileRow(
                  label: 'Identificación',
                  value: currentPatient?.document ?? 'No disponible',
                ),
                _ProfileRow(
                  label: 'Teléfono',
                  value: currentPatient?.phone ?? 'No disponible',
                ),
                _ProfileRow(
                  label: 'Código de paciente',
                  value: currentPatient?.id ?? user.id,
                ),
              ],
            ),
          ),
        ],
      ),
    );
  }

  Widget _buildEmptyState() {
    return Container(
      width: double.infinity,
      padding: const EdgeInsets.all(36),
      decoration: BoxDecoration(
        color: Colors.white,
        borderRadius: BorderRadius.circular(18),
        border: Border.all(color: const Color(0xFFE3E8EF)),
      ),
      child: const _EmptyContent(
        icon: Icons.medical_services_outlined,
        title: 'Aún no tienes órdenes vinculadas',
        message: 'Cuando tu odontólogo registre una orden aparecerá aquí.',
      ),
    );
  }

  String _formatDate(DateTime date) {
    return '${date.day.toString().padLeft(2, '0')}/'
        '${date.month.toString().padLeft(2, '0')}/'
        '${date.year}';
  }
}

class _MenuOption {
  final String title;
  final IconData icon;

  const _MenuOption(this.title, this.icon);
}

class _PageHeading extends StatelessWidget {
  final String title;
  final String subtitle;

  const _PageHeading({
    required this.title,
    required this.subtitle,
  });

  @override
  Widget build(BuildContext context) {
    return Column(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        Text(
          title,
          style: const TextStyle(
            color: AppColors.navy,
            fontSize: 30,
            fontWeight: FontWeight.bold,
          ),
        ),
        const SizedBox(height: 8),
        Text(
          subtitle,
          style: const TextStyle(
            color: Colors.black54,
            fontSize: 15,
          ),
        ),
      ],
    );
  }
}

class _ProfileRow extends StatelessWidget {
  final String label;
  final String value;

  const _ProfileRow({
    required this.label,
    required this.value,
  });

  @override
  Widget build(BuildContext context) {
    return Padding(
      padding: const EdgeInsets.symmetric(vertical: 12),
      child: Row(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Expanded(
            flex: 2,
            child: Text(
              label,
              style: const TextStyle(
                color: Colors.black54,
                fontSize: 14,
              ),
            ),
          ),
          Expanded(
            flex: 3,
            child: Text(
              value,
              style: const TextStyle(
                color: AppColors.navy,
                fontWeight: FontWeight.w600,
                fontSize: 14,
              ),
            ),
          ),
        ],
      ),
    );
  }
}

class _SummaryCard extends StatelessWidget {
  final IconData icon;
  final String title;
  final String value;
  final String description;

  const _SummaryCard({
    required this.icon,
    required this.title,
    required this.value,
    required this.description,
  });

  @override
  Widget build(BuildContext context) {
    return Container(
      padding: const EdgeInsets.all(20),
      decoration: BoxDecoration(
        color: Colors.white,
        borderRadius: BorderRadius.circular(16),
        border: Border.all(color: const Color(0xFFE3E8EF)),
      ),
      child: Row(
        children: [
          Container(
            width: 48,
            height: 48,
            decoration: BoxDecoration(
              color: AppColors.navy.withValues(alpha: 0.08),
              borderRadius: BorderRadius.circular(12),
            ),
            child: Icon(icon, color: AppColors.navy, size: 24),
          ),
          const SizedBox(width: 14),
          Expanded(
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Text(
                  title,
                  style: const TextStyle(
                    color: Colors.black54,
                    fontSize: 13,
                  ),
                ),
                const SizedBox(height: 4),
                Text(
                  value,
                  style: const TextStyle(
                    color: AppColors.navy,
                    fontSize: 22,
                    fontWeight: FontWeight.bold,
                  ),
                ),
                Text(
                  description,
                  style: const TextStyle(
                    color: Colors.black45,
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
  final String title;
  final String subtitle;
  final Widget child;

  const _Panel({
    required this.title,
    required this.subtitle,
    required this.child,
  });

  @override
  Widget build(BuildContext context) {
    return Container(
      width: double.infinity,
      padding: const EdgeInsets.all(20),
      decoration: BoxDecoration(
        color: Colors.white,
        borderRadius: BorderRadius.circular(16),
        border: Border.all(color: const Color(0xFFE3E8EF)),
      ),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Text(
            title,
            style: const TextStyle(
              color: AppColors.navy,
              fontSize: 19,
              fontWeight: FontWeight.bold,
            ),
          ),
          const SizedBox(height: 4),
          Text(
            subtitle,
            style: const TextStyle(
              color: Colors.black54,
              fontSize: 13,
            ),
          ),
          const SizedBox(height: 20),
          child,
        ],
      ),
    );
  }
}

class _OrderCard extends StatelessWidget {
  final OrderModel order;
  final VoidCallback onTap;

  const _OrderCard({
    required this.order,
    required this.onTap,
  });

  @override
  Widget build(BuildContext context) {
    return Container(
      padding: const EdgeInsets.all(18),
      decoration: BoxDecoration(
        color: const Color(0xFFFAFBFC),
        borderRadius: BorderRadius.circular(14),
        border: Border.all(color: const Color(0xFFE3E8EF)),
      ),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Row(
            mainAxisAlignment: MainAxisAlignment.spaceBetween,
            children: [
              Text(
                order.id,
                style: const TextStyle(
                  color: AppColors.navy,
                  fontWeight: FontWeight.bold,
                ),
              ),
              _StatusBadge(status: order.status),
            ],
          ),
          const SizedBox(height: 12),
          Text(
            order.type,
            style: const TextStyle(
              fontSize: 17,
              fontWeight: FontWeight.bold,
            ),
          ),
          const SizedBox(height: 5),
          Text(
            order.stage,
            style: const TextStyle(color: Colors.black54),
          ),
          const SizedBox(height: 14),
          ClipRRect(
            borderRadius: BorderRadius.circular(20),
            child: LinearProgressIndicator(
              value: (order.progress / 100).clamp(0.0, 1.0),
              minHeight: 8,
              backgroundColor: const Color(0xFFE8EDF3),
              valueColor: const AlwaysStoppedAnimation<Color>(
                AppColors.navy,
              ),
            ),
          ),
          const SizedBox(height: 12),
          Row(
            children: [
              Expanded(
                child: Text(
                  'Entrega estimada: ${_formatDate(order.delivery)}',
                  style: const TextStyle(
                    color: Colors.black54,
                    fontSize: 12,
                  ),
                ),
              ),
              TextButton(
                onPressed: onTap,
                child: const Text('Ver detalle'),
              ),
            ],
          ),
        ],
      ),
    );
  }

  String _formatDate(DateTime date) {
    return '${date.day.toString().padLeft(2, '0')}/'
        '${date.month.toString().padLeft(2, '0')}/'
        '${date.year}';
  }
}

class _PhaseStrip extends StatelessWidget {
  final OrderModel order;

  const _PhaseStrip({required this.order});

  @override
  Widget build(BuildContext context) {
    const stages = [
      'Solicitud registrada',
      'Información revisada',
      'Registros recibidos',
      'Diseño o modelado',
      'Fabricación',
      'Control de calidad',
      'Prueba clínica',
      'Finalizada',
      'Entregada',
    ];

    final currentIndex = stages.indexOf(order.stage);

    return SizedBox(
      height: 95,
      child: ListView.separated(
        scrollDirection: Axis.horizontal,
        itemCount: stages.length,
        separatorBuilder: (_, _) => const SizedBox(width: 8),
        itemBuilder: (context, index) {
          final isCurrent = index == currentIndex;
          final isDone = currentIndex >= 0 && index < currentIndex;

          return SizedBox(
            width: 105,
            child: Column(
              children: [
                Container(
                  width: 34,
                  height: 34,
                  decoration: BoxDecoration(
                    color: isDone || isCurrent
                        ? AppColors.navy
                        : const Color(0xFFE8EDF3),
                    shape: BoxShape.circle,
                  ),
                  child: Center(
                    child: Text(
                      isDone ? '✓' : '${index + 1}',
                      style: TextStyle(
                        color: isDone || isCurrent
                            ? Colors.white
                            : Colors.black45,
                        fontWeight: FontWeight.bold,
                        fontSize: 12,
                      ),
                    ),
                  ),
                ),
                const SizedBox(height: 7),
                Text(
                  stages[index]
                      .replaceAll('Información ', '')
                      .replaceAll(' o modelado', ''),
                  textAlign: TextAlign.center,
                  maxLines: 2,
                  overflow: TextOverflow.ellipsis,
                  style: TextStyle(
                    color: isCurrent ? AppColors.navy : Colors.black54,
                    fontSize: 11,
                    fontWeight:
                        isCurrent ? FontWeight.bold : FontWeight.normal,
                  ),
                ),
              ],
            ),
          );
        },
      ),
    );
  }
}

class _StatusBadge extends StatelessWidget {
  final String status;

  const _StatusBadge({required this.status});

  @override
  Widget build(BuildContext context) {
    Color background;
    Color foreground;

    if (status.contains('Finalizada') || status.contains('Entregada')) {
      background = const Color(0xFFE7F6EC);
      foreground = const Color(0xFF267A45);
    } else if (status.contains('Requiere') ||
        status.contains('Pendiente')) {
      background = const Color(0xFFFFF3DD);
      foreground = const Color(0xFF9A6500);
    } else {
      background = const Color(0xFFE8F0FF);
      foreground = AppColors.navy;
    }

    return Container(
      padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 6),
      decoration: BoxDecoration(
        color: background,
        borderRadius: BorderRadius.circular(20),
      ),
      child: Text(
        status,
        style: TextStyle(
          color: foreground,
          fontSize: 11,
          fontWeight: FontWeight.w600,
        ),
      ),
    );
  }
}

class _ActivityItem extends StatelessWidget {
  final OrderHistoryModel activity;

  const _ActivityItem({required this.activity});

  @override
  Widget build(BuildContext context) {
    return Padding(
      padding: const EdgeInsets.only(bottom: 18),
      child: Row(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Container(
            width: 36,
            height: 36,
            decoration: BoxDecoration(
              color: AppColors.navy.withValues(alpha: 0.08),
              shape: BoxShape.circle,
            ),
            child: const Icon(
              Icons.history,
              size: 18,
              color: AppColors.navy,
            ),
          ),
          const SizedBox(width: 12),
          Expanded(
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Text(
                  activity.action,
                  style: const TextStyle(
                    fontWeight: FontWeight.bold,
                    fontSize: 14,
                  ),
                ),
                const SizedBox(height: 3),
                Text(
                  '${activity.from} → ${activity.to} · ${activity.user}',
                  style: const TextStyle(
                    color: Colors.black54,
                    fontSize: 12,
                  ),
                ),
                const SizedBox(height: 3),
                Text(
                  _formatDate(activity.date),
                  style: const TextStyle(
                    color: Colors.black38,
                    fontSize: 11,
                  ),
                ),
                if (activity.note.isNotEmpty) ...[
                  const SizedBox(height: 4),
                  Text(
                    activity.note,
                    style: const TextStyle(
                      color: Colors.black54,
                      fontSize: 12,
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

  String _formatDate(DateTime date) {
    return '${date.day.toString().padLeft(2, '0')}/'
        '${date.month.toString().padLeft(2, '0')}/'
        '${date.year}';
  }
}

class _EmptyContent extends StatelessWidget {
  final IconData icon;
  final String title;
  final String message;

  const _EmptyContent({
    required this.icon,
    required this.title,
    required this.message,
  });

  @override
  Widget build(BuildContext context) {
    return Center(
      child: Padding(
        padding: const EdgeInsets.all(20),
        child: Column(
          children: [
            Icon(icon, size: 42, color: Colors.black26),
            const SizedBox(height: 12),
            Text(
              title,
              textAlign: TextAlign.center,
              style: const TextStyle(
                fontWeight: FontWeight.bold,
                fontSize: 17,
              ),
            ),
            const SizedBox(height: 6),
            Text(
              message,
              textAlign: TextAlign.center,
              style: const TextStyle(color: Colors.black54),
            ),
          ],
        ),
      ),
    );
  }
}
