import 'dart:async';
import 'package:flutter/material.dart';
import 'package:provider/provider.dart';
import '../theme/theme.dart';
import '../widgets/pk_components.dart';
import '../providers/auth_provider.dart';
import '../providers/tienda_provider.dart';
import '../providers/favoritos_provider.dart';
import '../services/deep_link_service.dart';
import '../services/pedido_service.dart';
import 'vitrina/vitrina_screens.dart';
import 'pedidos/mis_pedidos_screen.dart';
import 'tienda/tienda_screens.dart';
import 'cuenta/cuenta_screens.dart';
import 'favoritos/favoritos_screen.dart';
import 'auth/auth_screens.dart';

class MainNavigationScreen extends StatefulWidget {
  const MainNavigationScreen({super.key});

  @override
  State<MainNavigationScreen> createState() => _MainNavigationScreenState();
}

class _MainNavigationScreenState extends State<MainNavigationScreen> {
  int _currentIndex = 0;
  StreamSubscription<Uri>? _linkSub;
  AuthProvider? _authListenerRef;
  QrConfirmacionLink? _pendienteQr;
  String? _ultimaLlaveProcesada;
  bool _procesandoQr = false;

  @override
  void initState() {
    super.initState();
    WidgetsBinding.instance.addPostFrameCallback((_) {
      if (!mounted) return;
      final auth = Provider.of<AuthProvider>(context, listen: false);
      _authListenerRef = auth;
      auth.addListener(_alCambiarAuth);

      _linkSub = DeepLinkService.escucharEnlaces(_alRecibirQrLink);
      DeepLinkService.obtenerEnlaceInicial().then((link) {
        if (mounted && link != null) {
          _alRecibirQrLink(link);
        }
      });
    });
  }

  @override
  void dispose() {
    _linkSub?.cancel();
    _authListenerRef?.removeListener(_alCambiarAuth);
    super.dispose();
  }

  void _alCambiarAuth() {
    if (!mounted || _pendienteQr == null || _procesandoQr) return;
    final auth = _authListenerRef;
    if (auth != null && auth.tieneSesion) {
      final link = _pendienteQr!;
      _pendienteQr = null;
      Future.delayed(const Duration(milliseconds: 250), () {
        if (mounted) _procesarConfirmacionQr(link);
      });
    }
  }

  void _alRecibirQrLink(QrConfirmacionLink link) {
    if (!mounted) return;
    if (_procesandoQr || _ultimaLlaveProcesada == link.llaveUnica) return;
    _procesarConfirmacionQr(link);
  }

  Future<void> _procesarConfirmacionQr(QrConfirmacionLink link) async {
    final auth = Provider.of<AuthProvider>(context, listen: false);

    if (!auth.tieneSesion) {
      _pendienteQr = link;
      await showDialog<void>(
        context: context,
        builder: (ctx) => AlertDialog(
          shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(18)),
          title: Row(
            children: [
              const Icon(Icons.qr_code_scanner_rounded, color: PKColors.primario),
              const SizedBox(width: 8),
              Expanded(
                child: Text(
                  'Confirmar #${link.codigoPedido}',
                  style: const TextStyle(fontWeight: FontWeight.bold, fontSize: 17, fontFamily: 'DMSans'),
                ),
              ),
            ],
          ),
          content: const Text(
            'Inicia sesión con tu cuenta de vendedor para confirmar la entrega de este pedido directamente desde la app.',
            style: PKTextStyles.cuerpo,
          ),
          actions: [
            TextButton(
              onPressed: () {
                _pendienteQr = null;
                Navigator.pop(ctx);
              },
              child: const Text('Cancelar'),
            ),
            ElevatedButton(
              onPressed: () {
                Navigator.pop(ctx);
                Navigator.push(
                  context,
                  MaterialPageRoute(builder: (_) => const BienvenidaScreen()),
                );
              },
              style: ElevatedButton.styleFrom(
                backgroundColor: PKColors.primario,
                foregroundColor: PKColors.sobrePrimario,
                shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(10)),
              ),
              child: const Text('Iniciar sesión'),
            ),
          ],
        ),
      );
      return;
    }

    _procesandoQr = true;
    _ultimaLlaveProcesada = link.llaveUnica;
    setState(() => _currentIndex = 3);

    showDialog<void>(
      context: context,
      barrierDismissible: false,
      builder: (_) => PopScope(
        canPop: false,
        child: AlertDialog(
          shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(18)),
          content: Row(
            children: [
              const CircularProgressIndicator(color: PKColors.primario),
              const SizedBox(width: 16),
              Expanded(
                child: Text(
                  'Confirmando entrega de #${link.codigoPedido}...',
                  style: const TextStyle(fontWeight: FontWeight.w600, fontFamily: 'DMSans'),
                ),
              ),
            ],
          ),
        ),
      ),
    );

    try {
      await PedidoService.confirmarEntrega(link.codigoPedido, link.codigoEntrega);
      if (!mounted) return;
      Navigator.of(context, rootNavigator: true).pop();
      Provider.of<TiendaProvider>(context, listen: false).cargarMiTienda();
      pkSnackOk(context, '¡Pedido #${link.codigoPedido} confirmado y entregado!');

      await showDialog<void>(
        context: context,
        builder: (ctx) => AlertDialog(
          shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(18)),
          title: const Row(
            children: [
              Icon(Icons.check_circle_rounded, color: PKColors.primario, size: 28),
              SizedBox(width: 8),
              Expanded(
                child: Text(
                  '¡Entrega confirmada!',
                  style: TextStyle(fontWeight: FontWeight.w800, fontSize: 18, fontFamily: 'DMSans'),
                ),
              ),
            ],
          ),
          content: Text(
            'El pedido #${link.codigoPedido} fue marcado como entregado con éxito mediante el código QR.',
            style: PKTextStyles.cuerpo,
          ),
          actions: [
            TextButton(
              onPressed: () => Navigator.pop(ctx),
              child: const Text('Cerrar'),
            ),
            ElevatedButton(
              onPressed: () {
                Navigator.pop(ctx);
                Navigator.push(
                  context,
                  MaterialPageRoute(builder: (_) => const PedidosTiendaScreen()),
                );
              },
              style: ElevatedButton.styleFrom(
                backgroundColor: PKColors.primario,
                foregroundColor: PKColors.sobrePrimario,
                shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(10)),
              ),
              child: const Text('Ver pedidos'),
            ),
          ],
        ),
      );
    } catch (e) {
      if (!mounted) return;
      Navigator.of(context, rootNavigator: true).pop();
      _ultimaLlaveProcesada = null;
      await showDialog<void>(
        context: context,
        builder: (ctx) => AlertDialog(
          shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(18)),
          title: const Row(
            children: [
              Icon(Icons.error_outline_rounded, color: PKColors.error, size: 26),
              SizedBox(width: 8),
              Expanded(
                child: Text(
                  'No se pudo confirmar',
                  style: TextStyle(fontWeight: FontWeight.w700, fontSize: 17, fontFamily: 'DMSans'),
                ),
              ),
            ],
          ),
          content: Text(
            e.toString().replaceFirst('Exception: ', ''),
            style: PKTextStyles.cuerpo,
          ),
          actions: [
            ElevatedButton(
              onPressed: () => Navigator.pop(ctx),
              style: ElevatedButton.styleFrom(
                backgroundColor: PKColors.primario,
                foregroundColor: PKColors.sobrePrimario,
                shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(10)),
              ),
              child: const Text('Entendido'),
            ),
          ],
        ),
      );
    } finally {
      _procesandoQr = false;
    }
  }

  final List<Widget> _screens = const [
    VitrinaScreen(),
    FavoritosScreen(),
    MisPedidosScreen(),
    MiTiendaScreen(),
    CuentaScreen(),
  ];

  static const _items = [
    PKNavItem(icono: Icons.storefront_outlined,    iconoActivo: Icons.storefront,          etiqueta: 'Vitrina'),
    PKNavItem(icono: Icons.favorite_border_rounded, iconoActivo: Icons.favorite_rounded,   etiqueta: 'Favoritos'),
    PKNavItem(icono: Icons.receipt_long_outlined,  iconoActivo: Icons.receipt_long,         etiqueta: 'Mis pedidos'),
    PKNavItem(icono: Icons.shopping_bag_outlined,  iconoActivo: Icons.shopping_bag,         etiqueta: 'Mi tienda'),
    PKNavItem(icono: Icons.person_outline_rounded, iconoActivo: Icons.person_rounded,       etiqueta: 'Cuenta'),
  ];

  void _onItemTapped(int index) {
    final auth = Provider.of<AuthProvider>(context, listen: false);

    // Favoritos (index 1) accesible sin sesión (es local)
    if (index != 0 && index != 1 && !auth.tieneSesion) {
      Navigator.push(
        context,
        MaterialPageRoute(builder: (_) => const BienvenidaScreen()),
      );
      return;
    }

    if (index == 1) {
      Provider.of<FavoritosProvider>(context, listen: false).cargar();
    }

    if (index == 3) {
      Provider.of<TiendaProvider>(context, listen: false).cargarMiTienda();
    }

    setState(() => _currentIndex = index);
  }

  @override
  Widget build(BuildContext context) {
    final ancho = MediaQuery.of(context).size.width;

    if (ancho >= PKBreakpoints.mobile) {
      // ── Tableta/escritorio: NavigationRail lateral ─────────────────────────
      return Scaffold(
        body: Row(
          children: [
            Container(
              decoration: const BoxDecoration(
                border: Border(right: BorderSide(color: PKColors.borde)),
              ),
              child: NavigationRail(
                selectedIndex: _currentIndex,
                onDestinationSelected: _onItemTapped,
                backgroundColor: PKColors.tarjeta,
                indicatorColor: PKColors.primarioSuave,
                selectedIconTheme: const IconThemeData(color: PKColors.primario),
                selectedLabelTextStyle: const TextStyle(
                  fontFamily: 'DMSans',
                  fontSize: 12,
                  fontWeight: FontWeight.w700,
                  color: PKColors.primario,
                ),
                unselectedIconTheme: const IconThemeData(color: PKColors.iconoInactivo),
                unselectedLabelTextStyle: const TextStyle(
                  fontFamily: 'DMSans',
                  fontSize: 12,
                  color: PKColors.iconoInactivo,
                ),
                labelType: NavigationRailLabelType.all,
                destinations: _items
                    .map((i) => NavigationRailDestination(
                          icon: Icon(i.icono),
                          selectedIcon: Icon(i.iconoActivo ?? i.icono),
                          label: Text(i.etiqueta),
                        ))
                    .toList(),
              ),
            ),
            Expanded(
              child: IndexedStack(
                index: _currentIndex,
                children: _screens,
              ),
            ),
          ],
        ),
      );
    }

    // ── Móvil: NavigationBar inferior ──────────────────────────────────────
    return Scaffold(
      body: IndexedStack(
        index: _currentIndex,
        children: _screens,
      ),
      bottomNavigationBar: Container(
        decoration: const BoxDecoration(
          color: PKColors.tarjeta,
          border: Border(top: BorderSide(color: PKColors.borde)),
        ),
        child: NavigationBar(
          selectedIndex: _currentIndex,
          onDestinationSelected: _onItemTapped,
          destinations: _items
              .map((i) => NavigationDestination(
                    icon: Icon(i.icono),
                    selectedIcon: Icon(i.iconoActivo ?? i.icono),
                    label: i.etiqueta,
                  ))
              .toList(),
        ),
      ),
    );
  }
}
