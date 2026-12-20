import 'package:flutter/material.dart';
import 'package:provider/provider.dart';
import 'package:url_launcher/url_launcher.dart';
import '../../theme/theme.dart';
import '../../models/tienda.dart';
import '../../models/producto.dart';
import '../../providers/vitrina_provider.dart';
import '../../providers/cart_provider.dart';
import '../../providers/auth_provider.dart';
import '../../services/vitrina_service.dart';
import '../../widgets/item_cards.dart';
import '../../widgets/pk_components.dart';
import '../auth/auth_screens.dart';
import '../carrito/carrito_screens.dart';
import 'reportar_tienda_screen.dart';

// ══════════════════════════════════════════════════════════════════════════════
// VITRINA & CATÁLOGO — P05 Vitrina / P07 Detalle Tienda / P08 Detalle Producto
// Cumple con docs/DISENO-VISUAL.md
// ══════════════════════════════════════════════════════════════════════════════

// ─── P05: Vitrina Principal ───────────────────────────────────────────────────
enum VitrinaTab { tiendas, productos }

class VitrinaScreen extends StatefulWidget {
  const VitrinaScreen({super.key});

  @override
  State<VitrinaScreen> createState() => _VitrinaScreenState();
}

class _VitrinaScreenState extends State<VitrinaScreen> {
  final _searchController = TextEditingController();
  VitrinaTab _activeTab = VitrinaTab.tiendas;

  @override
  void initState() {
    super.initState();
    WidgetsBinding.instance.addPostFrameCallback((_) {
      Provider.of<VitrinaProvider>(context, listen: false).cargarInicial();
    });
  }

  @override
  void dispose() {
    _searchController.dispose();
    super.dispose();
  }

  @override
  Widget build(BuildContext context) {
    final vitrina = Provider.of<VitrinaProvider>(context);
    final auth = Provider.of<AuthProvider>(context);
    final cart = Provider.of<CartProvider>(context);

    return Scaffold(
      backgroundColor: PKColors.fondo,
      appBar: AppBar(
        title: const PKLogo(fontSize: 20),
        backgroundColor: PKColors.tarjeta,
        elevation: 0,
        actions: [
          // Botón Carrito con badge
          Stack(
            alignment: Alignment.center,
            children: [
              IconButton(
                icon: const Icon(Icons.shopping_bag_outlined, color: PKColors.primario),
                onPressed: () {
                  Navigator.push(
                    context,
                    MaterialPageRoute(builder: (_) => const CarritoScreen()),
                  );
                },
              ),
              if (cart.itemCount > 0)
                Positioned(
                  right: 8,
                  top: 8,
                  child: Container(
                    padding: const EdgeInsets.all(4),
                    decoration: const BoxDecoration(
                      color: PKColors.notificacion,
                      shape: BoxShape.circle,
                    ),
                    constraints: const BoxConstraints(minWidth: 18, minHeight: 18),
                    child: Text(
                      '${cart.itemCount}',
                      textAlign: TextAlign.center,
                      style: const TextStyle(
                        color: PKColors.sobrePrimario,
                        fontSize: 10,
                        fontWeight: FontWeight.bold,
                        fontFamily: 'DMSans',
                      ),
                    ),
                  ),
                ),
            ],
          ),
          if (!auth.tieneSesion)
            TextButton(
              onPressed: () {
                Navigator.push(context, MaterialPageRoute(builder: (_) => const BienvenidaScreen()));
              },
              child: const Text('Entrar'),
            ),
          const SizedBox(width: PKSpacing.sm),
        ],
      ),
      body: RefreshIndicator(
        color: PKColors.primario,
        onRefresh: () => vitrina.cargarInicial(),
        child: CustomScrollView(
          physics: const AlwaysScrollableScrollPhysics(),
          slivers: [
            // Cabecera Hero con mascota saludando y accesos sociales
            SliverToBoxAdapter(
              child: Padding(
                padding: const EdgeInsets.fromLTRB(PKSpacing.base, PKSpacing.md, PKSpacing.base, PKSpacing.xs),
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    // Barra de búsqueda pill redondeada (estilo mockup)
                    TextField(
                      controller: _searchController,
                      style: PKTextStyles.cuerpo,
                      decoration: InputDecoration(
                        hintText: 'Buscar tiendas o productos...',
                        prefixIcon: const Icon(Icons.search_rounded, color: PKColors.iconoInactivo),
                        suffixIcon: _searchController.text.isNotEmpty
                            ? IconButton(
                                icon: const Icon(Icons.close, size: 18, color: PKColors.secundario),
                                onPressed: () {
                                  _searchController.clear();
                                  setState(() {});
                                  vitrina.buscar('');
                                },
                              )
                            : null,
                        filled: true,
                        fillColor: PKColors.tarjeta,
                        contentPadding: const EdgeInsets.symmetric(vertical: 0, horizontal: PKSpacing.base),
                        enabledBorder: OutlineInputBorder(
                          borderRadius: BorderRadius.circular(999),
                          borderSide: const BorderSide(color: PKColors.borde),
                        ),
                        focusedBorder: OutlineInputBorder(
                          borderRadius: BorderRadius.circular(999),
                          borderSide: const BorderSide(color: PKColors.primario, width: 1.5),
                        ),
                      ),
                      onChanged: (val) => setState(() {}),
                      onSubmitted: (val) => vitrina.buscar(val),
                    ),
                    const SizedBox(height: PKSpacing.md),

                    // Banner ¡Hola! con Nutria saludando y redes sociales
                    Container(
                      width: double.infinity,
                      padding: const EdgeInsets.fromLTRB(PKSpacing.md, PKSpacing.sm, PKSpacing.base, PKSpacing.md),
                      decoration: BoxDecoration(
                        gradient: const LinearGradient(
                          colors: [PKColors.verdePastel, Color(0xFFEDF3E5)],
                          begin: Alignment.topLeft,
                          end: Alignment.bottomRight,
                        ),
                        borderRadius: BorderRadius.circular(18),
                        border: Border.all(color: PKColors.borde),
                      ),
                      child: Row(
                        children: [
                          const PKMascota(estado: MascotaEstado.saludo, size: 92),
                          const SizedBox(width: PKSpacing.sm),
                          Expanded(
                            child: Column(
                              crossAxisAlignment: CrossAxisAlignment.start,
                              children: [
                                Row(
                                  mainAxisAlignment: MainAxisAlignment.spaceBetween,
                                  children: [
                                    const Text(
                                      '¡Hola!',
                                      style: TextStyle(
                                        fontSize: 22,
                                        fontWeight: FontWeight.w800,
                                        color: PKColors.titulo,
                                        letterSpacing: -0.5,
                                        fontFamily: 'DMSans',
                                      ),
                                    ),
                                    _buildSocialShortcuts(vitrina),
                                  ],
                                ),
                                const SizedBox(height: 4),
                                const Text(
                                  'Explora los emprendimientos de tus compañeros en la UTB.',
                                  style: TextStyle(
                                    fontSize: 13,
                                    color: PKColors.secundario,
                                    height: 1.35,
                                    fontFamily: 'DMSans',
                                  ),
                                ),
                              ],
                            ),
                          ),
                        ],
                      ),
                    ),
                  ],
                ),
              ),
            ),

            // Selector Segmentado de Pestañas: Tiendas vs Productos
            SliverToBoxAdapter(
              child: Container(
                margin: const EdgeInsets.symmetric(horizontal: PKSpacing.base, vertical: PKSpacing.xs),
                padding: const EdgeInsets.all(4),
                decoration: BoxDecoration(
                  color: PKColors.neutroFondo,
                  borderRadius: BorderRadius.circular(14),
                  border: Border.all(color: PKColors.borde),
                ),
                child: Row(
                  children: [
                    Expanded(
                      child: GestureDetector(
                        onTap: () => setState(() => _activeTab = VitrinaTab.tiendas),
                        child: AnimatedContainer(
                          duration: const Duration(milliseconds: 180),
                          padding: const EdgeInsets.symmetric(vertical: 8),
                          decoration: BoxDecoration(
                            color: _activeTab == VitrinaTab.tiendas ? PKColors.tarjeta : Colors.transparent,
                            borderRadius: BorderRadius.circular(10),
                            boxShadow: _activeTab == VitrinaTab.tiendas ? PKShadows.tarjeta : null,
                          ),
                          child: Row(
                            mainAxisAlignment: MainAxisAlignment.center,
                            children: [
                              Icon(
                                Icons.storefront_outlined,
                                size: 16,
                                color: _activeTab == VitrinaTab.tiendas ? PKColors.primario : PKColors.iconoInactivo,
                              ),
                              const SizedBox(width: 6),
                              Text(
                                'Tiendas',
                                style: TextStyle(
                                  fontSize: 13,
                                  fontWeight: _activeTab == VitrinaTab.tiendas ? FontWeight.bold : FontWeight.w500,
                                  color: _activeTab == VitrinaTab.tiendas ? PKColors.primario : PKColors.secundario,
                                  fontFamily: 'DMSans',
                                ),
                              ),
                              const SizedBox(width: 5),
                              Container(
                                padding: const EdgeInsets.symmetric(horizontal: 6, vertical: 1),
                                decoration: BoxDecoration(
                                  color: _activeTab == VitrinaTab.tiendas ? PKColors.verdePastel : PKColors.borde,
                                  borderRadius: BorderRadius.circular(10),
                                ),
                                child: Text(
                                  '${vitrina.tiendas.length}',
                                  style: TextStyle(
                                    fontSize: 10,
                                    fontWeight: FontWeight.bold,
                                    color: _activeTab == VitrinaTab.tiendas ? PKColors.primario : PKColors.secundario,
                                    fontFamily: 'DMSans',
                                  ),
                                ),
                              ),
                            ],
                          ),
                        ),
                      ),
                    ),
                    Expanded(
                      child: GestureDetector(
                        onTap: () => setState(() => _activeTab = VitrinaTab.productos),
                        child: AnimatedContainer(
                          duration: const Duration(milliseconds: 180),
                          padding: const EdgeInsets.symmetric(vertical: 8),
                          decoration: BoxDecoration(
                            color: _activeTab == VitrinaTab.productos ? PKColors.tarjeta : Colors.transparent,
                            borderRadius: BorderRadius.circular(10),
                            boxShadow: _activeTab == VitrinaTab.productos ? PKShadows.tarjeta : null,
                          ),
                          child: Row(
                            mainAxisAlignment: MainAxisAlignment.center,
                            children: [
                              Icon(
                                Icons.inventory_2_outlined,
                                size: 16,
                                color: _activeTab == VitrinaTab.productos ? PKColors.primario : PKColors.iconoInactivo,
                              ),
                              const SizedBox(width: 6),
                              Text(
                                'Productos',
                                style: TextStyle(
                                  fontSize: 13,
                                  fontWeight: _activeTab == VitrinaTab.productos ? FontWeight.bold : FontWeight.w500,
                                  color: _activeTab == VitrinaTab.productos ? PKColors.primario : PKColors.secundario,
                                  fontFamily: 'DMSans',
                                ),
                              ),
                              const SizedBox(width: 5),
                              Container(
                                padding: const EdgeInsets.symmetric(horizontal: 6, vertical: 1),
                                decoration: BoxDecoration(
                                  color: _activeTab == VitrinaTab.productos ? PKColors.verdePastel : PKColors.borde,
                                  borderRadius: BorderRadius.circular(10),
                                ),
                                child: Text(
                                  '${vitrina.productos.length}',
                                  style: TextStyle(
                                    fontSize: 10,
                                    fontWeight: FontWeight.bold,
                                    color: _activeTab == VitrinaTab.productos ? PKColors.primario : PKColors.secundario,
                                    fontFamily: 'DMSans',
                                  ),
                                ),
                              ),
                            ],
                          ),
                        ),
                      ),
                    ),
                  ],
                ),
              ),
            ),

            const SliverToBoxAdapter(child: SizedBox(height: PKSpacing.xs)),

            // Categorías en tarjetas cuadradas pastel con íconos (estilo mockup)
            SliverToBoxAdapter(
              child: Padding(
                padding: const EdgeInsets.fromLTRB(PKSpacing.base, PKSpacing.xs, PKSpacing.base, 4),
                child: Row(
                  mainAxisAlignment: MainAxisAlignment.spaceBetween,
                  children: [
                    const Text(
                      'Categorías',
                      style: TextStyle(fontSize: 16, fontWeight: FontWeight.w800, color: PKColors.titulo, fontFamily: 'DMSans'),
                    ),
                    if (vitrina.categoriaSeleccionadaId != null)
                      GestureDetector(
                        onTap: () => vitrina.filtrarPorCategoria(null),
                        child: const Text(
                          'Ver todas →',
                          style: TextStyle(fontSize: 12, fontWeight: FontWeight.w700, color: PKColors.primario, fontFamily: 'DMSans'),
                        ),
                      ),
                  ],
                ),
              ),
            ),

            SliverToBoxAdapter(
              child: SizedBox(
                height: 92,
                child: ListView.builder(
                  scrollDirection: Axis.horizontal,
                  padding: const EdgeInsets.symmetric(horizontal: PKSpacing.base),
                  itemCount: vitrina.categorias.length + 1,
                  itemBuilder: (context, index) {
                    const pasteles = [
                      PKColors.duraznoPastel,
                      PKColors.verdePastel,
                      PKColors.azulPastel,
                      PKColors.lilaPastel,
                    ];
                    const iconosColor = [
                      Color(0xFF9C4207),
                      PKColors.primario,
                      Color(0xFF1E4E8C),
                      Color(0xFF6B3FA0),
                    ];
                    const iconosLista = [
                      Icons.restaurant_rounded,
                      Icons.bakery_dining_rounded,
                      Icons.school_rounded,
                      Icons.print_rounded,
                      Icons.local_cafe_rounded,
                      Icons.shopping_bag_rounded,
                    ];

                    if (index == 0) {
                      final isSelected = vitrina.categoriaSeleccionadaId == null;
                      return _CategorySquareTile(
                        label: 'Todas',
                        icon: Icons.grid_view_rounded,
                        bgColor: isSelected ? PKColors.primario : PKColors.tarjeta,
                        iconColor: isSelected ? PKColors.sobrePrimario : PKColors.primario,
                        selected: isSelected,
                        onTap: () => vitrina.filtrarPorCategoria(null),
                      );
                    }

                    final cat = vitrina.categorias[index - 1];
                    final isSelected = vitrina.categoriaSeleccionadaId == cat.id;
                    final lower = cat.nombre.toLowerCase();
                    final IconData iconData = lower.contains('tutor') || lower.contains('clase')
                        ? Icons.school_rounded
                        : (lower.contains('postre') || lower.contains('dulce')
                            ? Icons.bakery_dining_rounded
                            : (lower.contains('impres') || lower.contains('papel')
                                ? Icons.print_rounded
                                : (lower.contains('bebida')
                                    ? Icons.local_cafe_rounded
                                    : iconosLista[(index - 1) % iconosLista.length])));
                    final bg = pasteles[(index - 1) % pasteles.length];
                    final fg = iconosColor[(index - 1) % iconosColor.length];

                    return _CategorySquareTile(
                      label: cat.nombre,
                      icon: iconData,
                      bgColor: isSelected ? PKColors.primario : bg,
                      iconColor: isSelected ? PKColors.sobrePrimario : fg,
                      selected: isSelected,
                      onTap: () => vitrina.filtrarPorCategoria(isSelected ? null : cat.id),
                    );
                  },
                ),
              ),
            ),

            const SliverToBoxAdapter(child: SizedBox(height: PKSpacing.sm)),

            // --- Carrusel de Ofertas ---
            if (!vitrina.cargando && vitrina.ofertas.isNotEmpty)
              SliverToBoxAdapter(
                child: _CarruselOfertas(
                  ofertas: vitrina.ofertas,
                ),
              ),

            // Título de la sección según la pestaña activa
            SliverToBoxAdapter(
              child: Padding(
                padding: const EdgeInsets.symmetric(horizontal: PKSpacing.base, vertical: PKSpacing.sm),
                child: Row(
                  mainAxisAlignment: MainAxisAlignment.spaceBetween,
                  children: [
                    Text(
                      _activeTab == VitrinaTab.tiendas
                          ? 'Tiendas en el campus UTB (${vitrina.tiendas.length})'
                          : 'Catálogo de Productos (${vitrina.productos.length})',
                      style: PKTextStyles.tituloSeccion.copyWith(fontSize: 16),
                    ),
                  ],
                ),
              ),
            ),

            // Contenido dinámico según la pestaña activa (Tiendas o Productos)
            if (vitrina.cargando)
              SliverFillRemaining(
                hasScrollBody: false,
                child: const Padding(
                  padding: EdgeInsets.all(PKSpacing.xl),
                  child: PKCargandoMascota(mensaje: 'Buscando emprendimientos en el campus...'),
                ),
              )
            else if (vitrina.error != null)
              SliverFillRemaining(
                hasScrollBody: false,
                child: PKEstadoError(
                  mensaje: vitrina.error!,
                  onReintentar: () => vitrina.cargarInicial(),
                ),
              )
            else if (_activeTab == VitrinaTab.tiendas)
              // ─── Pestaña Tiendas ───
              vitrina.tiendas.isEmpty
                  ? SliverFillRemaining(
                      hasScrollBody: false,
                      child: Center(
                        child: Padding(
                          padding: const EdgeInsets.all(PKSpacing.xl),
                          child: Column(
                            mainAxisSize: MainAxisSize.min,
                            children: [
                              const PKMascota(estado: MascotaEstado.curiosa, size: 96),
                              const SizedBox(height: PKSpacing.md),
                              const Text(
                                'No encontramos tiendas',
                                style: TextStyle(fontSize: 16, fontWeight: FontWeight.bold, color: PKColors.titulo, fontFamily: 'DMSans'),
                              ),
                              const SizedBox(height: PKSpacing.xs),
                              const Text(
                                'Prueba buscando con otro término o revisa otra categoría.',
                                textAlign: TextAlign.center,
                                style: TextStyle(fontSize: 13, color: PKColors.secundario, fontFamily: 'DMSans'),
                              ),
                              const SizedBox(height: PKSpacing.base),
                              OutlinedButton.icon(
                                icon: const Icon(Icons.refresh, size: 16),
                                label: const Text('Ver todas las tiendas'),
                                onPressed: () {
                                  _searchController.clear();
                                  setState(() {});
                                  vitrina.limpiarFiltros();
                                },
                              ),
                            ],
                          ),
                        ),
                      ),
                    )
                  : SliverPadding(
                      padding: const EdgeInsets.symmetric(horizontal: PKSpacing.base),
                      sliver: SliverGrid(
                        gridDelegate: const SliverGridDelegateWithFixedCrossAxisCount(
                          crossAxisCount: 2,
                          crossAxisSpacing: 12,
                          mainAxisSpacing: 12,
                          childAspectRatio: 0.78,
                        ),
                        delegate: SliverChildBuilderDelegate(
                          (context, index) {
                            final tienda = vitrina.tiendas[index];
                            return StoreGridCard(
                              tienda: tienda,
                              onTap: () {
                                Navigator.push(
                                  context,
                                  MaterialPageRoute(builder: (_) => TiendaScreen(slug: tienda.slug)),
                                );
                              },
                            );
                          },
                          childCount: vitrina.tiendas.length,
                        ),
                      ),
                    )
            else
              // ─── Pestaña Productos ───
              vitrina.productos.isEmpty
                  ? SliverFillRemaining(
                      hasScrollBody: false,
                      child: Center(
                        child: Padding(
                          padding: const EdgeInsets.all(PKSpacing.xl),
                          child: Column(
                            mainAxisSize: MainAxisSize.min,
                            children: [
                              const PKMascota(estado: MascotaEstado.curiosa, size: 96),
                              const SizedBox(height: PKSpacing.md),
                              const Text(
                                'No encontramos productos',
                                style: TextStyle(fontSize: 16, fontWeight: FontWeight.bold, color: PKColors.titulo, fontFamily: 'DMSans'),
                              ),
                              const SizedBox(height: PKSpacing.xs),
                              const Text(
                                'Prueba buscando con otro término o revisa otra categoría.',
                                textAlign: TextAlign.center,
                                style: TextStyle(fontSize: 13, color: PKColors.secundario, fontFamily: 'DMSans'),
                              ),
                              const SizedBox(height: PKSpacing.base),
                              OutlinedButton.icon(
                                icon: const Icon(Icons.refresh, size: 16),
                                label: const Text('Ver todos los productos'),
                                onPressed: () {
                                  _searchController.clear();
                                  setState(() {});
                                  vitrina.limpiarFiltros();
                                },
                              ),
                            ],
                          ),
                        ),
                      ),
                    )
                  : SliverPadding(
                      padding: const EdgeInsets.symmetric(horizontal: PKSpacing.base),
                      sliver: SliverGrid(
                        gridDelegate: const SliverGridDelegateWithFixedCrossAxisCount(
                          crossAxisCount: 2,
                          crossAxisSpacing: 12,
                          mainAxisSpacing: 12,
                          childAspectRatio: 0.68,
                        ),
                        delegate: SliverChildBuilderDelegate(
                          (context, index) {
                            final producto = vitrina.productos[index];
                            return ProductGridCard(
                              producto: producto,
                              onTap: () {
                                if (producto.tiendaSlug != null && producto.tiendaSlug!.isNotEmpty) {
                                  Tienda? matchingTienda;
                                  for (final t in vitrina.tiendas) {
                                    if (t.slug == producto.tiendaSlug) {
                                      matchingTienda = t;
                                      break;
                                    }
                                  }
                                  if (matchingTienda != null) {
                                    Navigator.push(
                                      context,
                                      MaterialPageRoute(
                                        builder: (_) => ProductoScreen(producto: producto, tienda: matchingTienda!),
                                      ),
                                    );
                                  } else {
                                    Navigator.push(
                                      context,
                                      MaterialPageRoute(
                                        builder: (_) => TiendaScreen(slug: producto.tiendaSlug!),
                                      ),
                                    );
                                  }
                                }
                              },
                            );
                          },
                          childCount: vitrina.productos.length,
                        ),
                      ),
                    ),

            const SliverToBoxAdapter(child: SizedBox(height: 80)),
          ],
        ),
      ),
    );
  }

  Widget _buildSocialShortcuts(VitrinaProvider vitrina) {
    return Row(
      mainAxisSize: MainAxisSize.min,
      children: [
        _socialIconButton(
          tooltip: 'Instagram',
          icon: Icons.camera_alt_outlined,
          color: const Color(0xFFE1306C),
          bgColor: const Color(0xFFFDF2F8),
          borderColor: const Color(0xFFFBCFE8),
          url: vitrina.instagramUrl ?? 'https://instagram.com/puntokampus',
        ),
        const SizedBox(width: 6),
        _socialIconButton(
          tooltip: 'TikTok',
          icon: Icons.music_note_outlined,
          color: const Color(0xFF111827),
          bgColor: const Color(0xFFF3F4F6),
          borderColor: const Color(0xFFE5E7EB),
          url: vitrina.tiktokUrl ?? 'https://tiktok.com/@puntokampus',
        ),
        const SizedBox(width: 6),
        _socialIconButton(
          tooltip: 'Facebook',
          icon: Icons.facebook_outlined,
          color: const Color(0xFF1877F2),
          bgColor: const Color(0xFFEFF6FF),
          borderColor: const Color(0xFFBFDBFE),
          url: vitrina.facebookUrl ?? 'https://facebook.com/puntokampus',
        ),
      ],
    );
  }

  Widget _socialIconButton({
    required String tooltip,
    required IconData icon,
    required Color color,
    required Color bgColor,
    required Color borderColor,
    required String url,
  }) {
    return Tooltip(
      message: tooltip,
      child: InkWell(
        onTap: () async {
          final uri = Uri.parse(url);
          if (await canLaunchUrl(uri)) {
            await launchUrl(uri, mode: LaunchMode.externalApplication);
          }
        },
        borderRadius: BorderRadius.circular(8),
        child: Container(
          padding: const EdgeInsets.all(5),
          decoration: BoxDecoration(
            color: bgColor,
            borderRadius: BorderRadius.circular(8),
            border: Border.all(color: borderColor),
          ),
          child: Icon(icon, size: 16, color: color),
        ),
      ),
    );
  }
}

// ─── Carrusel de Ofertas ────────────────────────────────────────────────────
class _CarruselOfertas extends StatelessWidget {
  final List<Producto> ofertas;
  const _CarruselOfertas({required this.ofertas});

  @override
  Widget build(BuildContext context) {
    if (ofertas.isEmpty) return const SizedBox.shrink();

    return Column(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        Padding(
          padding: const EdgeInsets.symmetric(horizontal: PKSpacing.base, vertical: PKSpacing.sm),
          child: Row(
            children: [
              Container(
                padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 4),
                decoration: BoxDecoration(
                  color: PKColors.primario,
                  borderRadius: BorderRadius.circular(10),
                ),
                child: const Row(
                  mainAxisSize: MainAxisSize.min,
                  children: [
                    Icon(Icons.local_fire_department_rounded, size: 13, color: PKColors.sobrePrimario),
                    SizedBox(width: 4),
                    Text(
                      'OFERTAS',
                      style: TextStyle(
                        fontSize: 11,
                        fontWeight: FontWeight.bold,
                        color: PKColors.sobrePrimario,
                        letterSpacing: 0.5,
                        fontFamily: 'DMSans',
                      ),
                    ),
                  ],
                ),
              ),
            ],
          ),
        ),
        SizedBox(
          height: 160,
          child: ListView(
            scrollDirection: Axis.horizontal,
            padding: const EdgeInsets.symmetric(horizontal: PKSpacing.base),
            children: [
              ...ofertas.take(10).map((p) {
                return GestureDetector(
                  onTap: () {
                    if (p.tiendaSlug != null && p.tiendaSlug!.isNotEmpty) {
                      Navigator.push(
                        context,
                        MaterialPageRoute(builder: (_) => TiendaScreen(slug: p.tiendaSlug!)),
                      );
                    }
                  },
                  child: Container(
                    width: 175,
                    margin: const EdgeInsets.only(right: PKSpacing.md, bottom: PKSpacing.sm),
                    decoration: BoxDecoration(
                      color: PKColors.tarjeta,
                      borderRadius: BorderRadius.circular(14),
                      border: Border.all(color: PKColors.borde, width: 1.5),
                      boxShadow: PKShadows.tarjeta,
                    ),
                    clipBehavior: Clip.antiAlias,
                    child: Column(
                      crossAxisAlignment: CrossAxisAlignment.start,
                      children: [
                        // Imagen de oferta con badge
                        Stack(
                          children: [
                            Container(
                              height: 80,
                              width: double.infinity,
                              color: PKColors.neutroFondo,
                              child: (p.primeraFotoUrl != null && p.primeraFotoUrl!.isNotEmpty)
                                  ? Image.network(
                                      p.primeraFotoUrl!,
                                      fit: BoxFit.cover,
                                      errorBuilder: (_, __, ___) => const Center(
                                        child: Icon(Icons.fastfood_outlined, color: PKColors.secundario, size: 28),
                                      ),
                                    )
                                  : const Center(
                                      child: Icon(Icons.fastfood_outlined, color: PKColors.secundario, size: 28),
                                    ),
                            ),
                            Positioned(
                              top: 6,
                              right: 6,
                              child: Container(
                                padding: const EdgeInsets.symmetric(horizontal: 6, vertical: 2),
                                decoration: BoxDecoration(
                                  color: PKColors.alerta,
                                  borderRadius: BorderRadius.circular(5),
                                ),
                                child: Text(
                                  '-${p.porcentajeDescuento.toStringAsFixed(0)}% OFF',
                                  style: const TextStyle(
                                    fontSize: 10,
                                    fontWeight: FontWeight.w800,
                                    color: PKColors.sobrePrimario,
                                    fontFamily: 'DMSans',
                                  ),
                                ),
                              ),
                            ),
                            Positioned(
                              top: 6,
                              left: 6,
                              child: FavProductoButton(productoId: p.id, size: 16),
                            ),
                          ],
                        ),
                        Padding(
                          padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 6),
                          child: Column(
                            crossAxisAlignment: CrossAxisAlignment.start,
                            children: [
                              Text(
                                p.nombre,
                                style: const TextStyle(
                                  fontSize: 12,
                                  fontWeight: FontWeight.bold,
                                  color: PKColors.titulo,
                                  fontFamily: 'DMSans',
                                ),
                                maxLines: 1,
                                overflow: TextOverflow.ellipsis,
                              ),
                              const SizedBox(height: 2),
                              Row(
                                children: [
                                  Text(
                                    '\$${p.precioEfectivo.toStringAsFixed(2)}',
                                    style: const TextStyle(
                                      fontSize: 13,
                                      fontWeight: FontWeight.w800,
                                      color: PKColors.primario,
                                      fontFamily: 'DMSans',
                                    ),
                                  ),
                                  const SizedBox(width: 4),
                                  Text(
                                    '\$${p.precio.toStringAsFixed(2)}',
                                    style: const TextStyle(
                                      fontSize: 10,
                                      decoration: TextDecoration.lineThrough,
                                      color: PKColors.secundario,
                                      fontFamily: 'DMSans',
                                    ),
                                  ),
                                ],
                              ),
                              if (p.tiendaNombre != null)
                                Row(
                                  children: [
                                    const Icon(Icons.storefront_outlined, size: 11, color: PKColors.secundario),
                                    const SizedBox(width: 3),
                                    Expanded(
                                      child: Text(
                                        '${p.tiendaNombre}',
                                        style: const TextStyle(fontSize: 10, color: PKColors.secundario, fontFamily: 'DMSans'),
                                        maxLines: 1,
                                        overflow: TextOverflow.ellipsis,
                                      ),
                                    ),
                                  ],
                                ),
                            ],
                          ),
                        ),
                      ],
                    ),
                  ),
                );
              }),
            ],
          ),
        ),
        const SizedBox(height: PKSpacing.sm),
      ],
    );
  }
}

// ─── P07: Detalle de Tienda y Catálogo ─────────────────────────────────────────
class TiendaScreen extends StatefulWidget {
  final String slug;
  const TiendaScreen({super.key, required this.slug});

  @override
  State<TiendaScreen> createState() => _TiendaScreenState();
}

class _TiendaScreenState extends State<TiendaScreen> {
  Tienda? _tienda;
  bool _cargando = true;
  String? _error;

  @override
  void initState() {
    super.initState();
    _cargar();
  }

  void _cargar() async {
    setState(() {
      _cargando = true;
      _error = null;
    });

    try {
      final t = await VitrinaService.getTiendaDetalle(widget.slug);
      setState(() {
        _tienda = t;
        _cargando = false;
      });
    } catch (e) {
      setState(() {
        _error = e.toString();
        _cargando = false;
      });
    }
  }

  @override
  Widget build(BuildContext context) {
    final cart = Provider.of<CartProvider>(context);

    if (_cargando) {
      return Scaffold(
        backgroundColor: PKColors.fondo,
        appBar: AppBar(title: const Text('Cargando tienda...')),
        body: const PKCargandoMascota(mensaje: 'Cargando catálogo de la tienda...'),
      );
    }

    if (_error != null || _tienda == null) {
      return Scaffold(
        backgroundColor: PKColors.fondo,
        appBar: AppBar(title: const Text('Error')),
        body: PKEstadoError(mensaje: _error ?? 'Tienda no disponible.', onReintentar: _cargar),
      );
    }

    final t = _tienda!;

    return Scaffold(
      backgroundColor: PKColors.fondo,
      appBar: AppBar(
        title: Text(t.nombre),
        actions: [
          FavTiendaButton(tiendaId: t.id),
          IconButton(
            icon: const Icon(Icons.flag_outlined, color: PKColors.secundario),
            tooltip: 'Reportar tienda',
            onPressed: () {
              Navigator.push(
                context,
                MaterialPageRoute(builder: (_) => ReportarTiendaScreen(tienda: t)),
              );
            },
          ),
          IconButton(
            icon: const Icon(Icons.shopping_bag_outlined),
            onPressed: () => Navigator.push(context, MaterialPageRoute(builder: (_) => const CarritoScreen())),
          ),
        ],
      ),
      bottomNavigationBar: cart.itemCount > 0 && cart.tiendaId == t.id
          ? Container(
              padding: const EdgeInsets.all(PKSpacing.base),
              decoration: const BoxDecoration(
                color: PKColors.tarjeta,
                border: Border(top: BorderSide(color: PKColors.borde)),
                boxShadow: PKShadows.tarjeta,
              ),
              child: PKBotonPrimario(
                texto: 'Ver carrito (${cart.itemCount}) · \$${cart.total.toStringAsFixed(2)}',
                icono: Icons.shopping_bag_outlined,
                onPressed: () => Navigator.push(context, MaterialPageRoute(builder: (_) => const CarritoScreen())),
              ),
            )
          : null,
      body: SingleChildScrollView(
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            // Cabecera de la Tienda con portada curva y avatar circular (estilo mockup)
            Container(
              margin: const EdgeInsets.fromLTRB(PKSpacing.base, PKSpacing.md, PKSpacing.base, 0),
              decoration: BoxDecoration(
                color: PKColors.tarjeta,
                borderRadius: PKRadii.tarjetaAll,
                border: Border.all(color: PKColors.borde),
                boxShadow: PKShadows.tarjeta,
              ),
              clipBehavior: Clip.antiAlias,
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  SizedBox(
                    height: 112,
                    width: double.infinity,
                    child: Stack(
                      clipBehavior: Clip.none,
                      children: [
                        Container(
                          height: 112,
                          width: double.infinity,
                          decoration: const BoxDecoration(
                            gradient: LinearGradient(
                              colors: [PKColors.primario, PKColors.verdeSecundario],
                              begin: Alignment.topLeft,
                              end: Alignment.bottomRight,
                            ),
                          ),
                          child: (t.portadaUrl != null && t.portadaUrl!.isNotEmpty)
                              ? Image.network(t.portadaUrl!, fit: BoxFit.cover)
                              : null,
                        ),
                        Positioned(
                          left: PKSpacing.lg,
                          bottom: -30,
                          child: Container(
                            width: 68,
                            height: 68,
                            decoration: BoxDecoration(
                              color: PKColors.tarjeta,
                              shape: BoxShape.circle,
                              border: Border.all(color: PKColors.tarjeta, width: 3.5),
                              boxShadow: PKShadows.tarjeta,
                            ),
                            clipBehavior: Clip.antiAlias,
                            child: (t.logoUrl != null && t.logoUrl!.isNotEmpty)
                                ? Image.network(
                                    t.logoUrl!,
                                    fit: BoxFit.cover,
                                    errorBuilder: (_, __, ___) => Center(
                                      child: Text(
                                        t.nombre.isNotEmpty ? t.nombre[0].toUpperCase() : 'T',
                                        style: const TextStyle(fontSize: 26, fontWeight: FontWeight.bold, color: PKColors.primario, fontFamily: 'DMSans'),
                                      ),
                                    ),
                                  )
                                : Center(
                                    child: Text(
                                      t.nombre.isNotEmpty ? t.nombre[0].toUpperCase() : 'T',
                                      style: const TextStyle(fontSize: 26, fontWeight: FontWeight.bold, color: PKColors.primario, fontFamily: 'DMSans'),
                                    ),
                                  ),
                          ),
                        ),
                      ],
                    ),
                  ),
                  Padding(
                    padding: const EdgeInsets.fromLTRB(PKSpacing.lg, 36, PKSpacing.lg, PKSpacing.lg),
                    child: Column(
                      crossAxisAlignment: CrossAxisAlignment.start,
                      children: [
                        Row(
                          crossAxisAlignment: CrossAxisAlignment.center,
                          children: [
                            Expanded(child: Text(t.nombre, style: PKTextStyles.tituloTarjeta.copyWith(fontSize: 19))),
                            if (t.esPremium)
                              const PKInsigniaSaco10()
                            else
                              const PKInsigniaMatriculado(),
                          ],
                        ),
                        const SizedBox(height: 6),
                        Wrap(
                          spacing: 10,
                          runSpacing: 4,
                          crossAxisAlignment: WrapCrossAlignment.center,
                          children: [
                            if (t.estrellasPromedio != null && t.estrellasTotal > 0)
                              Row(
                                mainAxisSize: MainAxisSize.min,
                                children: [
                                  const Icon(Icons.star_rounded, size: 16, color: PKColors.amarilloDorado),
                                  const SizedBox(width: 4),
                                  Text(
                                    '${t.estrellasPromedio!.toStringAsFixed(1)} (${t.estrellasTotal} reseñas)',
                                    style: const TextStyle(fontSize: 13, fontWeight: FontWeight.w700, color: PKColors.titulo, fontFamily: 'DMSans'),
                                  ),
                                ],
                              )
                            else
                              const Row(
                                mainAxisSize: MainAxisSize.min,
                                children: [
                                  Icon(Icons.star_outline_rounded, size: 15, color: PKColors.iconoInactivo),
                                  SizedBox(width: 4),
                                  Text(
                                    'Nueva • Sin calificaciones',
                                    style: TextStyle(fontSize: 12, color: PKColors.secundario, fontStyle: FontStyle.italic, fontFamily: 'DMSans'),
                                  ),
                                ],
                              ),
                            Row(
                              mainAxisSize: MainAxisSize.min,
                              children: [
                                Icon(
                                  Icons.circle,
                                  size: 8,
                                  color: t.puedeRecibirPedidos
                                      ? (t.estaAbierto ? PKColors.verdeNatural : PKColors.notificacion)
                                      : PKColors.alerta,
                                ),
                                const SizedBox(width: 5),
                                Text(
                                  !t.puedeRecibirPedidos
                                      ? 'Pausada'
                                      : (t.estaAbierto ? 'Abierto ahora' : 'Cerrado ahora'),
                                  style: TextStyle(
                                    fontSize: 12,
                                    fontWeight: FontWeight.w700,
                                    color: t.puedeRecibirPedidos && t.estaAbierto ? PKColors.primario : PKColors.secundario,
                                    fontFamily: 'DMSans',
                                  ),
                                ),
                              ],
                            ),
                          ],
                        ),
                  if (t.descripcion != null && t.descripcion!.isNotEmpty) ...[
                    const SizedBox(height: PKSpacing.md),
                    Text(t.descripcion!, style: PKTextStyles.cuerpo),
                  ],
                  if (t.puntoEntrega != null || t.horario != null) ...[
                    const SizedBox(height: PKSpacing.md),
                    Row(
                      children: [
                        if (t.puntoEntrega != null)
                          Expanded(
                            child: Container(
                              padding: const EdgeInsets.all(PKSpacing.sm),
                              decoration: BoxDecoration(
                                color: PKColors.verdePastel,
                                borderRadius: PKRadii.botonAll,
                              ),
                              child: Column(
                                children: [
                                  const Icon(Icons.location_on_outlined, size: 18, color: PKColors.primario),
                                  const SizedBox(height: 2),
                                  Text(
                                    t.puntoEntrega!.nombre,
                                    textAlign: TextAlign.center,
                                    style: PKTextStyles.etiqueta.copyWith(color: PKColors.titulo, fontWeight: FontWeight.w600),
                                    maxLines: 2,
                                    overflow: TextOverflow.ellipsis,
                                  ),
                                ],
                              ),
                            ),
                          ),
                        if (t.puntoEntrega != null && t.horario != null) const SizedBox(width: PKSpacing.sm),
                        if (t.horario != null)
                          Expanded(
                            child: Container(
                              padding: const EdgeInsets.all(PKSpacing.sm),
                              decoration: BoxDecoration(
                                color: PKColors.verdePastel,
                                borderRadius: PKRadii.botonAll,
                              ),
                              child: Column(
                                children: [
                                  const Icon(Icons.schedule_outlined, size: 18, color: PKColors.primario),
                                  const SizedBox(height: 2),
                                  Text(
                                    t.horario!,
                                    textAlign: TextAlign.center,
                                    style: PKTextStyles.etiqueta.copyWith(color: PKColors.titulo, fontWeight: FontWeight.w600),
                                    maxLines: 2,
                                    overflow: TextOverflow.ellipsis,
                                  ),
                                ],
                              ),
                            ),
                          ),
                      ],
                    ),
                  ],
                  if (!t.puedeRecibirPedidos) ...[
                    const SizedBox(height: PKSpacing.sm),
                    Container(
                      padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 8),
                      decoration: BoxDecoration(
                        color: PKColors.avisoFondo,
                        borderRadius: BorderRadius.circular(10),
                        border: Border.all(color: PKColors.alerta.withOpacity(0.4)),
                      ),
                      child: Row(
                        children: [
                          const PKMascota(estado: MascotaEstado.dormida, size: 46),
                          const SizedBox(width: 8),
                          Expanded(
                            child: Text(
                              !t.recibiendoPedidos
                                  ? 'Esta tienda ha pausado sus pedidos temporalmente.'
                                  : 'Fuera de horario de atención. Abre ${t.siguienteApertura ?? "próximamente"}.',
                              style: const TextStyle(
                                fontSize: 12,
                                color: PKColors.avisoTextoOscuro,
                                fontWeight: FontWeight.w600,
                                fontFamily: 'DMSans',
                              ),
                            ),
                          ),
                        ],
                      ),
                    ),
                  ],
                      ],
                    ),
                  ),
                ],
              ),
            ),

            const SizedBox(height: PKSpacing.base),

            // Catálogo de Productos
            Padding(
              padding: const EdgeInsets.symmetric(horizontal: PKSpacing.base, vertical: PKSpacing.sm),
              child: Text(
                'Productos disponibles (${t.productos.length})',
                style: PKTextStyles.tituloSeccion.copyWith(fontSize: 16),
              ),
            ),

            if (t.productos.isEmpty)
              const Padding(
                padding: EdgeInsets.all(PKSpacing.xl),
                child: Center(
                  child: PKEstadoVacio(
                    icono: Icons.inventory_2_outlined,
                    titulo: 'Sin productos aún',
                    subtitulo: 'Esta tienda todavía no ha publicado productos.',
                  ),
                ),
              )
            else
              GridView.builder(
                shrinkWrap: true,
                physics: const NeverScrollableScrollPhysics(),
                padding: const EdgeInsets.symmetric(horizontal: PKSpacing.base),
                gridDelegate: const SliverGridDelegateWithFixedCrossAxisCount(
                  crossAxisCount: 2,
                  crossAxisSpacing: 12,
                  mainAxisSpacing: 12,
                  childAspectRatio: 0.74,
                ),
                itemCount: t.productos.length,
                itemBuilder: (context, index) {
                  final prod = t.productos[index];
                  return ProductCatalogGridCard(
                    producto: prod,
                    onTap: () {
                      Navigator.push(
                        context,
                        MaterialPageRoute(builder: (_) => ProductoScreen(producto: prod, tienda: t)),
                      );
                    },
                    onAddToCart: () {
                      if (!t.puedeRecibirPedidos) {
                        pkSnackError(context, 'Esta tienda no está recibiendo pedidos en este momento.');
                        return;
                      }
                      final agregado = cart.agregarProducto(prod, t);
                      if (!agregado) {
                        showDialog(
                          context: context,
                          builder: (ctx) => AlertDialog(
                            title: const Text('Cambiar de tienda'),
                            content: Text(
                              'Tu carrito tiene productos de "${cart.tiendaNombre}". ¿Quieres vaciarlo y empezar con "${t.nombre}"?',
                            ),
                            actions: [
                              TextButton(
                                onPressed: () => Navigator.pop(ctx),
                                child: const Text('Mantener carrito'),
                              ),
                              PKBotonPrimario(
                                texto: 'Vaciar y continuar',
                                onPressed: () {
                                  cart.forzarAgregar(prod, t);
                                  Navigator.pop(ctx);
                                  pkSnackOk(context, '${prod.nombre} agregado al carrito');
                                },
                              ),
                            ],
                          ),
                        );
                      } else {
                        pkSnackOk(context, '${prod.nombre} agregado al carrito');
                      }
                    },
                  );
                },
              ),

            const SizedBox(height: PKSpacing.xxl),
          ],
        ),
      ),
    );
  }
}

// ─── P08: Detalle de Producto ─────────────────────────────────────────────────
class ProductoScreen extends StatefulWidget {
  final Producto producto;
  final Tienda tienda;
  const ProductoScreen({super.key, required this.producto, required this.tienda});

  @override
  State<ProductoScreen> createState() => _ProductoScreenState();
}

class _ProductoScreenState extends State<ProductoScreen> {
  int _cantidad = 1;

  @override
  Widget build(BuildContext context) {
    final cart = Provider.of<CartProvider>(context);
    final p = widget.producto;

    return Scaffold(
      backgroundColor: PKColors.fondo,
      appBar: AppBar(
        title: Text(p.nombre),
        actions: [
          FavProductoButton(productoId: p.id),
          IconButton(
            icon: const Icon(Icons.shopping_bag_outlined),
            onPressed: () => Navigator.push(context, MaterialPageRoute(builder: (_) => const CarritoScreen())),
          ),
        ],
      ),
      bottomNavigationBar: Container(
        padding: const EdgeInsets.all(PKSpacing.base),
        decoration: const BoxDecoration(
          color: PKColors.tarjeta,
          border: Border(top: BorderSide(color: PKColors.borde)),
          boxShadow: PKShadows.tarjeta,
        ),
        child: Row(
          children: [
            // Selector de cantidad (1..20)
            Container(
              decoration: BoxDecoration(
                color: PKColors.tarjeta,
                border: Border.all(color: PKColors.borde),
                borderRadius: PKRadii.botonAll,
              ),
              child: Row(
                children: [
                  IconButton(
                    icon: const Icon(Icons.remove, size: 18),
                    onPressed: _cantidad > 1 ? () => setState(() => _cantidad--) : null,
                  ),
                  Text('$_cantidad', style: PKTextStyles.tituloTarjeta),
                  IconButton(
                    icon: const Icon(Icons.add, size: 18),
                    onPressed: _cantidad < 20 ? () => setState(() => _cantidad++) : null,
                  ),
                ],
              ),
            ),
            const SizedBox(width: PKSpacing.base),
            Expanded(
              child: PKBotonPrimario(
                texto: !widget.tienda.puedeRecibirPedidos
                    ? 'Tienda en pausa'
                    : (p.disponible ? 'Agregar \$${(p.precioEfectivo * _cantidad).toStringAsFixed(2)}' : 'Agotado'),
                icono: Icons.add_shopping_cart,
                onPressed: (p.disponible && widget.tienda.puedeRecibirPedidos)
                    ? () {
                        final agregado = cart.agregarProducto(p, widget.tienda, cantidad: _cantidad);
                        if (agregado) {
                          pkSnackOk(context, '${p.nombre} agregado al carrito');
                          Navigator.pop(context);
                        } else {
                          cart.forzarAgregar(p, widget.tienda, cantidad: _cantidad);
                          pkSnackOk(context, '${p.nombre} agregado al carrito');
                          Navigator.pop(context);
                        }
                      }
                    : null,
              ),
            ),
          ],
        ),
      ),
      body: SingleChildScrollView(
        padding: const EdgeInsets.all(PKSpacing.base),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            if (p.primeraFotoUrl != null && p.primeraFotoUrl!.isNotEmpty)
              Container(
                height: 250,
                width: double.infinity,
                decoration: BoxDecoration(
                  borderRadius: PKRadii.tarjetaAll,
                  color: PKColors.neutroFondo,
                  border: Border.all(color: PKColors.borde),
                ),
                clipBehavior: Clip.antiAlias,
                child: Image.network(
                  p.primeraFotoUrl!,
                  fit: BoxFit.cover,
                  errorBuilder: (_, __, ___) => const Center(
                    child: Icon(Icons.fastfood_outlined, size: 64, color: PKColors.secundario),
                  ),
                ),
              ),
            const SizedBox(height: PKSpacing.base),
            Text(p.nombre, style: PKTextStyles.tituloPantalla.copyWith(fontSize: 22)),
            const SizedBox(height: PKSpacing.xs),
            // ─── Tienda + calificación del vendedor en detalle de producto ───
            Row(
              children: [
                const Icon(Icons.storefront_outlined, size: 14, color: PKColors.secundario),
                const SizedBox(width: 4),
                Text(widget.tienda.nombre, style: PKTextStyles.etiqueta),
                const SizedBox(width: 10),
                if (widget.tienda.estrellasPromedio != null && widget.tienda.estrellasTotal > 0) ...[
                  const Icon(Icons.star_rounded, size: 14, color: PKColors.amarilloDorado),
                  const SizedBox(width: 2),
                  Text(
                    '${widget.tienda.estrellasPromedio!.toStringAsFixed(1)} (${widget.tienda.estrellasTotal})',
                    style: const TextStyle(
                      fontSize: 12,
                      fontWeight: FontWeight.w700,
                      color: PKColors.titulo,
                      fontFamily: 'DMSans',
                    ),
                  ),
                ] else
                  const Row(
                    mainAxisSize: MainAxisSize.min,
                    children: [
                      Icon(Icons.auto_awesome_rounded, size: 13, color: PKColors.secundario),
                      SizedBox(width: 4),
                      Text(
                        'Nueva',
                        style: TextStyle(fontSize: 12, color: PKColors.secundario, fontFamily: 'DMSans'),
                      ),
                    ],
                  ),
              ],
            ),
            const SizedBox(height: PKSpacing.sm),
            if (p.tieneDescuento) ...[
              Row(
                children: [
                  Text('\$${p.precioEfectivo.toStringAsFixed(2)}', style: PKTextStyles.precioGrande),
                  const SizedBox(width: PKSpacing.sm),
                  Text(
                    '\$${p.precio.toStringAsFixed(2)}',
                    style: PKTextStyles.tituloTarjeta.copyWith(
                      decoration: TextDecoration.lineThrough,
                      color: PKColors.secundario,
                    ),
                  ),
                  const SizedBox(width: PKSpacing.sm),
                  Container(
                    padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 2),
                    decoration: BoxDecoration(
                      color: PKColors.alerta,
                      borderRadius: BorderRadius.circular(6),
                    ),
                    child: Text(
                      '${p.porcentajeDescuento.toStringAsFixed(0)}% OFF',
                      style: const TextStyle(
                        fontSize: 12,
                        fontWeight: FontWeight.bold,
                        color: PKColors.sobrePrimario,
                        fontFamily: 'DMSans',
                      ),
                    ),
                  ),
                ],
              ),
            ] else ...[
              Text('\$${p.precio.toStringAsFixed(2)}', style: PKTextStyles.precioGrande),
            ],
            const SizedBox(height: PKSpacing.base),
            if (p.descripcion != null && p.descripcion!.isNotEmpty) ...[
              Text('Descripción', style: PKTextStyles.tituloTarjeta),
              const SizedBox(height: PKSpacing.xs),
              Text(p.descripcion!, style: PKTextStyles.cuerpo),
            ],
          ],
        ),
      ),
    );
  }
}

class _CategorySquareTile extends StatelessWidget {
  final String label;
  final IconData icon;
  final Color bgColor;
  final Color iconColor;
  final bool selected;
  final VoidCallback onTap;

  const _CategorySquareTile({
    required this.label,
    required this.icon,
    required this.bgColor,
    required this.iconColor,
    required this.selected,
    required this.onTap,
  });

  @override
  Widget build(BuildContext context) {
    return GestureDetector(
      onTap: onTap,
      child: Container(
        width: 76,
        margin: const EdgeInsets.only(right: 10),
        child: Column(
          mainAxisSize: MainAxisSize.min,
          children: [
            AnimatedContainer(
              duration: const Duration(milliseconds: 160),
              width: 64,
              height: 60,
              decoration: BoxDecoration(
                color: bgColor,
                borderRadius: BorderRadius.circular(18),
                border: Border.all(
                  color: selected ? PKColors.primario : Colors.transparent,
                  width: 2,
                ),
                boxShadow: PKShadows.tarjeta,
              ),
              child: Icon(icon, size: 26, color: iconColor),
            ),
            const SizedBox(height: 5),
            Text(
              label,
              maxLines: 1,
              overflow: TextOverflow.ellipsis,
              textAlign: TextAlign.center,
              style: TextStyle(
                fontSize: 11.5,
                fontWeight: selected ? FontWeight.w800 : FontWeight.w600,
                color: selected ? PKColors.primario : PKColors.titulo,
                fontFamily: 'DMSans',
              ),
            ),
          ],
        ),
      ),
    );
  }
}
