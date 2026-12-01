
import 'package:flutter/material.dart';

import '../models/models.dart';
import '../state/app_state.dart';
import '../theme/app_colors.dart';
import '../widgets/app_button.dart';
import '../widgets/app_logo.dart';
import 'clinica_dashboard_screen.dart';
import 'odontologo_dashboard_screen.dart';
import 'paciente_dashboard_screen.dart';

class AuthScreen extends StatefulWidget {
  const AuthScreen({super.key});

  @override
  State<AuthScreen> createState() => _AuthScreenState();
}

class _AuthScreenState extends State<AuthScreen> {
  late final TextEditingController emailController;
  late final TextEditingController passwordController;

  late final AppState appState;

  UserRole selectedRole = UserRole.paciente;

  bool obscurePassword = true;
  bool isLoading = false;

  @override
  void initState() {
    super.initState();

    emailController = TextEditingController();
    passwordController = TextEditingController();

    appState = AppState();
  }

  @override
  void dispose() {
    emailController.dispose();
    passwordController.dispose();
    appState.dispose();
    super.dispose();
  }

  String get roleLabel {
    switch (selectedRole) {
      case UserRole.paciente:
        return 'Paciente';
      case UserRole.odontologo:
        return 'Odontólogo';
      case UserRole.clinica:
        return 'Clínica';
    }
  }

  void _changeRole(UserRole role) {
    setState(() {
      selectedRole = role;
      emailController.clear();
      passwordController.clear();
    });
  }

  Future<void> _login() async {
    final email = emailController.text.trim();
    final password = passwordController.text.trim();

    if (email.isEmpty || password.isEmpty) {
      _showMessage('Completa el correo y la contraseña.');
      return;
    }

    setState(() {
      isLoading = true;
    });

    await Future.delayed(const Duration(milliseconds: 400));

    if (!mounted) return;

    final user = appState.authenticate(
      email: email,
      password: password,
      role: selectedRole,
    );

    if (!mounted) return;

    setState(() {
      isLoading = false;
    });

    if (user == null) {
      _showMessage(
        'Los datos de acceso no son correctos para el rol seleccionado.',
      );
      return;
    }

    if (user.role == UserRole.paciente) {
      Navigator.push(
        context,
        MaterialPageRoute(
          builder: (_) => PatientDashboardScreen(
            appState: appState,
            user: user,
          ),
        ),
      );
    } else if (user.role == UserRole.odontologo) {
      Navigator.push(
        context,
        MaterialPageRoute(
          builder: (_) => OdontologoDashboardScreen(
            appState: appState,
            user: user,
          ),
        ),
      );
    } else if (user.role == UserRole.clinica) {
      Navigator.push(
        context,
        MaterialPageRoute(
          builder: (_) => ClinicaDashboardScreen(
            appState: appState,
            user: user,
          ),
        ),
      );
    }

    passwordController.clear();
  }

  void _showMessage(String message) {
    ScaffoldMessenger.of(context).showSnackBar(
      SnackBar(
        content: Text(message),
        behavior: SnackBarBehavior.floating,
      ),
    );
  }

  @override
  Widget build(BuildContext context) {
    final isWide = MediaQuery.of(context).size.width >= 850;

    return Scaffold(
      backgroundColor: const Color(0xFFF4F7FB),
      body: SafeArea(
        child: Center(
          child: SingleChildScrollView(
            padding: const EdgeInsets.all(24),
            child: ConstrainedBox(
              constraints: const BoxConstraints(
                maxWidth: 1050,
              ),
              child: isWide
                  ? Row(
                      children: [
                        Expanded(
                          child: _buildWelcomePanel(),
                        ),
                        const SizedBox(width: 35),
                        SizedBox(
                          width: 410,
                          child: _buildLoginCard(),
                        ),
                      ],
                    )
                  : Column(
                      children: [
                        _buildWelcomePanel(),
                        const SizedBox(height: 25),
                        _buildLoginCard(),
                      ],
                    ),
            ),
          ),
        ),
      ),
    );
  }

  Widget _buildWelcomePanel() {
    return Container(
      width: double.infinity,
      padding: const EdgeInsets.all(35),
      decoration: BoxDecoration(
        gradient: const LinearGradient(
          colors: [
            Color(0xFF2563EB),
            Color(0xFF1D4ED8),
          ],
          begin: Alignment.topLeft,
          end: Alignment.bottomRight,
        ),
        borderRadius: BorderRadius.circular(25),
      ),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          const AppLogo(),
          const SizedBox(height: 25),
          const Text(
            'Lab-Track',
            style: TextStyle(
              color: Colors.white,
              fontSize: 34,
              fontWeight: FontWeight.w800,
            ),
          ),
          const SizedBox(height: 12),
          Text(
            'Gestión y seguimiento de prótesis dentales.',
            style: TextStyle(
              color: Colors.white.withValues(alpha: 0.9),
              fontSize: 16,
              height: 1.5,
            ),
          ),
          const SizedBox(height: 30),
          _feature(
            Icons.track_changes_outlined,
            'Seguimiento de órdenes',
          ),
          _feature(
            Icons.people_outline,
            'Gestión de pacientes',
          ),
          _feature(
            Icons.medical_services_outlined,
            'Conexión entre clínicas y odontólogos',
          ),
        ],
      ),
    );
  }

  Widget _feature(
    IconData icon,
    String text,
  ) {
    return Padding(
      padding: const EdgeInsets.only(bottom: 14),
      child: Row(
        children: [
          Container(
            width: 38,
            height: 38,
            decoration: BoxDecoration(
              color: Colors.white.withValues(alpha: 0.15),
              borderRadius: BorderRadius.circular(11),
            ),
            child: Icon(
              icon,
              color: Colors.white,
              size: 20,
            ),
          ),
          const SizedBox(width: 12),
          Expanded(
            child: Text(
              text,
              style: const TextStyle(
                color: Colors.white,
                fontSize: 14,
                fontWeight: FontWeight.w600,
              ),
            ),
          ),
        ],
      ),
    );
  }

  Widget _buildLoginCard() {
    return Container(
      width: double.infinity,
      padding: const EdgeInsets.all(30),
      decoration: BoxDecoration(
        color: Colors.white,
        borderRadius: BorderRadius.circular(22),
        border: Border.all(
          color: Colors.grey.withValues(alpha: 0.12),
        ),
        boxShadow: [
          BoxShadow(
            color: Colors.black.withValues(alpha: 0.05),
            blurRadius: 20,
            offset: const Offset(0, 8),
          ),
        ],
      ),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          const Text(
            'Iniciar sesión',
            style: TextStyle(
              color: Color(0xFF172033),
              fontSize: 25,
              fontWeight: FontWeight.w800,
            ),
          ),
          const SizedBox(height: 7),
          Text(
            'Accede a tu cuenta como $roleLabel.',
            style: TextStyle(
              color: Colors.grey.shade600,
              fontSize: 13,
            ),
          ),
          const SizedBox(height: 25),
          const Text(
            'Tipo de usuario',
            style: TextStyle(
              fontSize: 13,
              fontWeight: FontWeight.w700,
              color: Color(0xFF172033),
            ),
          ),
          const SizedBox(height: 9),
          _buildRoleSelector(),
          const SizedBox(height: 20),
          _buildEmailField(),
          const SizedBox(height: 16),
          _buildPasswordField(),
          const SizedBox(height: 25),
          AppButton(
            text: isLoading ? 'Ingresando...' : 'Iniciar sesión',
            onPressed: isLoading ? null : _login,
          ),
          const SizedBox(height: 18),
          Center(
            child: Text(
              'Demo: contraseña Demo1234',
              style: TextStyle(
                color: Colors.grey.shade500,
                fontSize: 11,
              ),
            ),
          ),
        ],
      ),
    );
  }

  Widget _buildEmailField() {
    return TextField(
      controller: emailController,
      keyboardType: TextInputType.emailAddress,
      decoration: InputDecoration(
        labelText: 'Correo electrónico',
        hintText: 'Ingresa tu correo',
        prefixIcon: const Icon(Icons.email_outlined),
        filled: true,
        fillColor: const Color(0xFFF8FAFC),
        border: OutlineInputBorder(
          borderRadius: BorderRadius.circular(12),
        ),
        focusedBorder: const OutlineInputBorder(
          borderRadius: BorderRadius.all(
            Radius.circular(12),
          ),
          borderSide: BorderSide(
            color: Color(0xFF2563EB),
            width: 2,
          ),
        ),
      ),
    );
  }

  Widget _buildPasswordField() {
    return TextField(
      controller: passwordController,
      obscureText: obscurePassword,
      decoration: InputDecoration(
        labelText: 'Contraseña',
        hintText: 'Ingresa tu contraseña',
        prefixIcon: const Icon(Icons.lock_outline),
        suffixIcon: IconButton(
          onPressed: () {
            setState(() {
              obscurePassword = !obscurePassword;
            });
          },
          icon: Icon(
            obscurePassword
                ? Icons.visibility_outlined
                : Icons.visibility_off_outlined,
          ),
        ),
        filled: true,
        fillColor: const Color(0xFFF8FAFC),
        border: OutlineInputBorder(
          borderRadius: BorderRadius.circular(12),
        ),
        focusedBorder: const OutlineInputBorder(
          borderRadius: BorderRadius.all(
            Radius.circular(12),
          ),
          borderSide: BorderSide(
            color: Color(0xFF2563EB),
            width: 2,
          ),
        ),
      ),
    );
  }

  Widget _buildRoleSelector() {
    return Container(
      padding: const EdgeInsets.all(4),
      decoration: BoxDecoration(
        color: const Color(0xFFF1F5F9),
        borderRadius: BorderRadius.circular(12),
      ),
      child: Row(
        children: [
          Expanded(
            child: _roleButton(
              UserRole.paciente,
              Icons.person_outline,
              'Paciente',
            ),
          ),
          Expanded(
            child: _roleButton(
              UserRole.odontologo,
              Icons.medical_services_outlined,
              'Odontólogo',
            ),
          ),
          Expanded(
            child: _roleButton(
              UserRole.clinica,
              Icons.business_outlined,
              'Clínica',
            ),
          ),
        ],
      ),
    );
  }

  Widget _roleButton(
    UserRole role,
    IconData icon,
    String label,
  ) {
    final selected = selectedRole == role;

    return InkWell(
      onTap: () => _changeRole(role),
      borderRadius: BorderRadius.circular(9),
      child: Container(
        padding: const EdgeInsets.symmetric(
          vertical: 10,
          horizontal: 4,
        ),
        decoration: BoxDecoration(
          color: selected ? Colors.white : Colors.transparent,
          borderRadius: BorderRadius.circular(9),
          boxShadow: selected
              ? [
                  BoxShadow(
                    color: Colors.black.withValues(alpha: 0.05),
                    blurRadius: 5,
                    offset: const Offset(0, 2),
                  ),
                ]
              : null,
        ),
        child: Column(
          children: [
            Icon(
              icon,
              size: 20,
              color: selected
                  ? AppColors.blue
                  : Colors.grey.shade600,
            ),
            const SizedBox(height: 4),
            Text(
              label,
              textAlign: TextAlign.center,
              style: TextStyle(
                color: selected
                    ? AppColors.blue
                    : Colors.grey.shade600,
                fontSize: 10,
                fontWeight:
                    selected ? FontWeight.w800 : FontWeight.w600,
              ),
            ),
          ],
        ),
      ),
    );
  }
}
