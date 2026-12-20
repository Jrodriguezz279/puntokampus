import 'dart:typed_data';
import 'package:flutter/material.dart';
import 'package:flutter/services.dart';
import 'package:provider/provider.dart';
import '../../theme/theme.dart';
import '../../constants/app_strings.dart';
import '../../models/pedido.dart';
import '../../models/producto.dart';
import '../../models/tienda.dart';
import '../../providers/auth_provider.dart';
import '../../providers/tienda_provider.dart';
import '../../providers/vitrina_provider.dart';
import '../../services/pedido_service.dart';
import '../../services/tienda_service.dart';
import '../../widgets/pk_components.dart';
import '../../widgets/calificar_bottom_sheet.dart';
import '../vitrina/vitrina_screens.dart';
import 'premium_screen.dart';

// ══════════════════════════════════════════════════════════════════════════════
// MI TIENDA — P14 Crear/Editar Tienda / P15 Panel Mi Tienda / P16 Nuevo Producto / P17 Pedidos
// Cumple con docs/DISENO-VISUAL.md
// ══════════════════════════════════════════════════════════════════════════════

// ─── P15: Mi Tienda (Panel del Vendedor) ───────────────────────────────────────
class MiTiendaScreen extends StatefulWidget {
  const MiTiendaScreen({super.key});

  @override
  State<MiTiendaScreen> createState() => _MiTiendaScreenState();
}

class _MiTiendaScreenState extends State<MiTiendaScreen> {
  @override
  void initState() {
    super.initState();
    WidgetsBinding.instance.addPostFrameCallback((_) {
      Provider.of<TiendaProvider>(context, listen: false).cargarMiTienda();
    });
  }

  Future<void> _abrirFormProducto([Producto? prod]) async {
    await Navigator.push(
      context,
      MaterialPageRoute(
        builder: (_) => FormProductoScreen(productoExistente: prod),
      ),
    );
    if (mounted) {
      Provider.of<TiendaProvider>(context, listen: false).cargarMiTienda();
    }
  }

  @override
  Widget build(BuildContext context) {
    final tiendaProv = Provider.of<TiendaProvider>(context);

    if (tiendaProv.cargando) {
      return Scaffold(
        backgroundColor: PKColors.fondo,
        appBar: AppBar(title: const Text('Mi Tienda')),
        body: const Padding(
          padding: EdgeInsets.all(PKSpacing.base),
          child: Column(
            children: [
              PKEsqueleto(height: 120),
              SizedBox(height: PKSpacing.base),
              PKEsqueleto(height: 120),
            ],
          ),
        ),
      );
    }

    if (!tiendaProv.tieneTienda) {
      // P14 Invitación a crear tienda
      return Scaffold(
        backgroundColor: PKColors.fondo,
        appBar: AppBar(
          title: const Text('Mi Tienda'),
          actions: [
            IconButton(
              icon: const Icon(Icons.refresh),
              tooltip: 'Actualizar',
              onPressed: () => tiendaProv.cargarMiTienda(),
            ),
          ],
        ),
        body: RefreshIndicator(
          color: PKColors.primario,
          onRefresh: () => tiendaProv.cargarMiTienda(),
          child: SingleChildScrollView(
            physics: const AlwaysScrollableScrollPhysics(),
            child: SizedBox(
              height: MediaQuery.of(context).size.height * 0.7,
              child: PKEstadoVacio(
                icono: Icons.storefront_outlined,
                titulo: 'Crea tu tienda en la UTB',
                subtitulo: '¿Vendes comida, snacks, accesorios o servicios en el campus? Llega a miles de estudiantes.',
                botonTexto: AppStrings.btnCrearTienda,
                onBoton: () {
                  Navigator.push(
                    context,
                    MaterialPageRoute(builder: (_) => const FormTiendaScreen()),
                  );
                },
              ),
            ),
          ),
        ),
      );
    }

    final t = tiendaProv.miTienda!;

    return Scaffold(
      backgroundColor: PKColors.fondo,
      appBar: AppBar(
        title: Text(t.nombre),
        actions: [
          IconButton(
            icon: const Icon(Icons.edit_outlined),
            tooltip: 'Editar tienda',
            onPressed: () {
              Navigator.push(
                context,
                MaterialPageRoute(builder: (_) => FormTiendaScreen(tienda: t)),
              );
            },
          ),
        ],
      ),
      floatingActionButton: FloatingActionButton.extended(
        onPressed: () => _abrirFormProducto(),
        backgroundColor: PKColors.primario,
        foregroundColor: PKColors.sobrePrimario,
        elevation: 2,
        icon: const Icon(Icons.add),
        label: const Text('Nuevo Producto', style: TextStyle(fontWeight: FontWeight.bold, fontFamily: 'DMSans')),
      ),
      body: RefreshIndicator(
        color: PKColors.primario,
        onRefresh: () => tiendaProv.cargarMiTienda(),
        child: SingleChildScrollView(
          padding: const EdgeInsets.all(PKSpacing.base),
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              // Tarjeta Resumen
              PKTarjeta(
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    Row(
                      crossAxisAlignment: CrossAxisAlignment.start,
                      children: [
                        Container(
                          width: 54,
                          height: 54,
                          decoration: BoxDecoration(
                            color: PKColors.primarioSuave,
                            borderRadius: PKRadii.imagenAll,
                            border: Border.all(color: PKColors.borde),
                          ),
                          clipBehavior: Clip.antiAlias,
                          child: (t.logoUrl != null && t.logoUrl!.isNotEmpty)
                              ? Image.network(
                                  t.logoUrl!,
                                  fit: BoxFit.cover,
                                  errorBuilder: (_, __, ___) => Center(
                                    child: Text(
                                      t.nombre.isNotEmpty ? t.nombre[0].toUpperCase() : 'T',
                                      style: const TextStyle(fontSize: 22, fontWeight: FontWeight.bold, color: PKColors.primario, fontFamily: 'DMSans'),
                                    ),
                                  ),
                                )
                              : Center(
                                  child: Text(
                                    t.nombre.isNotEmpty ? t.nombre[0].toUpperCase() : 'T',
                                    style: const TextStyle(fontSize: 22, fontWeight: FontWeight.bold, color: PKColors.primario, fontFamily: 'DMSans'),
                                  ),
                                ),
                        ),
                        const SizedBox(width: PKSpacing.md),
                        Expanded(
                          child: Column(
                            crossAxisAlignment: CrossAxisAlignment.start,
                            children: [
                              Row(
                                mainAxisAlignment: MainAxisAlignment.spaceBetween,
                                children: [
                                  Expanded(
                                    child: Text(t.nombre, style: PKTextStyles.tituloTarjeta),
                                  ),
                                  if (t.esPremium)
                                    const PKInsigniaSaco10()
                                  else
                                    const PKInsigniaMatriculado(),
                                ],
                              ),
                              if (t.descripcion != null && t.descripcion!.isNotEmpty) ...[
                                const SizedBox(height: PKSpacing.xs),
                                Text(t.descripcion!, style: PKTextStyles.cuerpo),
                              ],
                            ],
                          ),
                        ),
                      ],
                    ),
                    const SizedBox(height: PKSpacing.sm),
                    if (t.puntoEntrega != null)
                      PKInfoLinea(icono: Icons.place_outlined, texto: 'Entrega: ${t.puntoEntrega!.nombre}'),
                    if (t.horario != null)
                      PKInfoLinea(icono: Icons.schedule_outlined, texto: 'Horario: ${t.horario}'),
                    const SizedBox(height: PKSpacing.sm),
                    SizedBox(
                      width: double.infinity,
                      height: 36,
                      child: ElevatedButton.icon(
                        onPressed: () {
                          Navigator.push(
                            context,
                            MaterialPageRoute(builder: (_) => TiendaScreen(slug: t.slug)),
                          );
                        },
                        icon: const Icon(Icons.visibility_outlined, size: 16),
                        label: const Text('Ver mi tienda', style: TextStyle(fontSize: 13, fontWeight: FontWeight.w700, fontFamily: 'DMSans')),
                        style: ElevatedButton.styleFrom(
                          backgroundColor: PKColors.verdePastel,
                          foregroundColor: PKColors.primario,
                          elevation: 0,
                          shape: const StadiumBorder(),
                        ),
                      ),
                    ),
                  ],
                ),
              ),

              const SizedBox(height: PKSpacing.base),

              // Tramo 2: Interruptor "Recibiendo pedidos"
              PKTarjeta(
                padding: const EdgeInsets.symmetric(horizontal: PKSpacing.md, vertical: PKSpacing.sm),
                child: Row(
                  children: [
                    Container(
                      padding: const EdgeInsets.all(PKSpacing.sm),
                      decoration: BoxDecoration(
                        color: t.puedeRecibirPedidos ? PKColors.okFondo : PKColors.errorFondo,
                        shape: BoxShape.circle,
                      ),
                      child: Icon(
                        t.puedeRecibirPedidos ? Icons.storefront : Icons.pause_circle_outline,
                        color: t.puedeRecibirPedidos ? PKColors.okTexto : PKColors.error,
                      ),
                    ),
                    const SizedBox(width: PKSpacing.md),
                    Expanded(
                      child: Column(
                        crossAxisAlignment: CrossAxisAlignment.start,
                        children: [
                          Text(
                            t.recibiendoPedidos ? 'Recibiendo pedidos' : 'No estoy recibiendo pedidos',
                            style: PKTextStyles.tituloTarjeta.copyWith(fontSize: 15),
                          ),
                          const SizedBox(height: 2),
                          Text(
                            t.recibiendoPedidos
                                ? (t.estaAbierto ? 'Abierta ahora en campus' : (t.siguienteApertura != null ? 'Abre ${t.siguienteApertura}' : 'Aceptando pedidos'))
                                : 'Tu tienda está pausada en la vitrina',
                            style: PKTextStyles.etiqueta.copyWith(
                              color: t.puedeRecibirPedidos ? PKColors.okTexto : PKColors.error,
                            ),
                          ),
                        ],
                      ),
                    ),
                    Switch(
                      value: t.recibiendoPedidos,
                      activeColor: PKColors.primario,
                      onChanged: (val) async {
                        await tiendaProv.toggleRecibiendoPedidos();
                        if (context.mounted) {
                          pkSnackOk(
                            context,
                            val ? 'Tu tienda ahora recibe pedidos' : 'Has pausado los pedidos',
                          );
                        }
                      },
                    ),
                  ],
                ),
              ),

              const SizedBox(height: PKSpacing.base),

              // Botón Pedidos Recibidos
              PKTarjeta(
                padding: EdgeInsets.zero,
                child: ListTile(
                  leading: Container(
                    padding: const EdgeInsets.all(PKSpacing.sm),
                    decoration: const BoxDecoration(
                      color: PKColors.primarioSuave,
                      shape: BoxShape.circle,
                    ),
                    child: const Icon(Icons.inbox_outlined, color: PKColors.primario),
                  ),
                  title: Text('Pedidos de mi tienda', style: PKTextStyles.tituloTarjeta.copyWith(fontSize: 15)),
                  subtitle: Text('Gestionar pedidos entrantes y entregas', style: PKTextStyles.etiqueta),
                  trailing: const Icon(Icons.chevron_right, color: PKColors.secundario),
                  onTap: () {
                    Navigator.push(
                      context,
                      MaterialPageRoute(builder: (_) => const PedidosTiendaScreen()),
                    );
                  },
                ),
              ),

              const SizedBox(height: PKSpacing.base),

              // P18: Tarjeta Plan Premium (Sacó 10)
              PKTarjeta(
                padding: EdgeInsets.zero,
                child: ListTile(
                  leading: Container(
                    padding: const EdgeInsets.all(PKSpacing.sm),
                    decoration: BoxDecoration(
                      color: t.esPremium ? PKColors.okFondo : PKColors.primarioSuave,
                      shape: BoxShape.circle,
                    ),
                    child: Icon(
                      Icons.star_rounded,
                      color: t.esPremium ? PKColors.okTexto : PKColors.primario,
                    ),
                  ),
                  title: Text(
                    t.esPremium ? 'Plan Premium Activo (Sacó 10)' : 'Mejorar a Plan Premium',
                    style: PKTextStyles.tituloTarjeta.copyWith(fontSize: 15),
                  ),
                  subtitle: Text(
                    t.esPremium ? 'Tu tienda cuenta con insignia y portada' : 'Insignia dorada y máxima visibilidad',
                    style: PKTextStyles.etiqueta,
                  ),
                  trailing: const Icon(Icons.chevron_right, color: PKColors.secundario),
                  onTap: () {
                    Navigator.push(
                      context,
                      MaterialPageRoute(builder: (_) => const PremiumScreen()),
                    );
                  },
                ),
              ),

              const SizedBox(height: PKSpacing.lg),

              // Lista de Productos de la Tienda
              Text('Mis Productos (${t.productos.length})', style: PKTextStyles.tituloSeccion.copyWith(fontSize: 16)),
              const SizedBox(height: PKSpacing.sm),

              if (t.productos.isEmpty)
                const PKEstadoVacio(
                  icono: Icons.inventory_2_outlined,
                  titulo: 'Sin productos aún',
                  subtitulo: AppStrings.emptyMisProductos,
                )
              else
                ListView.builder(
                  shrinkWrap: true,
                  physics: const NeverScrollableScrollPhysics(),
                  itemCount: t.productos.length,
                  itemBuilder: (context, index) {
                    final prod = t.productos[index];
                    return Container(
                      margin: const EdgeInsets.only(bottom: PKSpacing.sm),
                      child: Material(
                        color: Colors.transparent,
                        borderRadius: PKRadii.tarjetaAll,
                        child: InkWell(
                          borderRadius: PKRadii.tarjetaAll,
                          onTap: () => _abrirFormProducto(prod),
                          child: PKTarjeta(
                            padding: const EdgeInsets.symmetric(horizontal: PKSpacing.base, vertical: PKSpacing.sm),
                            child: Row(
                              children: [
                                Container(
                                  width: 54,
                                  height: 54,
                                  decoration: BoxDecoration(
                                    color: PKColors.neutroFondo,
                                    borderRadius: PKRadii.imagenAll,
                                    border: Border.all(color: PKColors.borde),
                                  ),
                                  clipBehavior: Clip.antiAlias,
                                  child: (prod.primeraFotoUrl != null && prod.primeraFotoUrl!.isNotEmpty)
                                      ? Image.network(
                                          prod.primeraFotoUrl!,
                                          fit: BoxFit.cover,
                                          errorBuilder: (_, __, ___) => const Icon(Icons.fastfood_outlined, color: PKColors.secundario),
                                        )
                                      : const Icon(Icons.fastfood_outlined, color: PKColors.secundario),
                                ),
                                const SizedBox(width: PKSpacing.md),
                                Expanded(
                                  child: Column(
                                    crossAxisAlignment: CrossAxisAlignment.start,
                                    children: [
                                      Text(
                                        prod.nombre,
                                        style: PKTextStyles.tituloTarjeta.copyWith(fontSize: 15),
                                        maxLines: 2,
                                        overflow: TextOverflow.ellipsis,
                                      ),
                                      const SizedBox(height: 4),
                                      Wrap(
                                        spacing: 6,
                                        runSpacing: 4,
                                        crossAxisAlignment: WrapCrossAlignment.center,
                                        children: [
                                          if (prod.tieneDescuento) ...[
                                            Text(
                                              '\$${prod.precioEfectivo.toStringAsFixed(2)}',
                                              style: const TextStyle(
                                                fontWeight: FontWeight.bold,
                                                fontSize: 14,
                                                color: PKColors.primario,
                                                fontFamily: 'DMSans',
                                              ),
                                            ),
                                            Text(
                                              '\$${prod.precio.toStringAsFixed(2)}',
                                              style: const TextStyle(
                                                fontSize: 11,
                                                decoration: TextDecoration.lineThrough,
                                                color: PKColors.secundario,
                                                fontFamily: 'DMSans',
                                              ),
                                            ),
                                            Container(
                                              padding: const EdgeInsets.symmetric(horizontal: 5, vertical: 1.5),
                                              decoration: BoxDecoration(
                                                color: PKColors.alerta,
                                                borderRadius: BorderRadius.circular(4),
                                              ),
                                              child: Text(
                                                '-${prod.porcentajeDescuento.toStringAsFixed(0)}%',
                                                style: const TextStyle(
                                                  fontSize: 9,
                                                  fontWeight: FontWeight.bold,
                                                  color: PKColors.sobrePrimario,
                                                  fontFamily: 'DMSans',
                                                ),
                                              ),
                                            ),
                                          ] else ...[
                                            Text(
                                              '\$${prod.precio.toStringAsFixed(2)}',
                                              style: const TextStyle(
                                                fontWeight: FontWeight.bold,
                                                fontSize: 14,
                                                color: PKColors.primario,
                                                fontFamily: 'DMSans',
                                              ),
                                            ),
                                          ],
                                          Container(
                                            padding: const EdgeInsets.symmetric(horizontal: 6, vertical: 2),
                                            decoration: BoxDecoration(
                                              color: prod.disponible ? PKColors.okFondo : PKColors.neutroFondo,
                                              borderRadius: BorderRadius.circular(4),
                                            ),
                                            child: Text(
                                              prod.disponible ? "Disponible" : "Agotado",
                                              style: TextStyle(
                                                fontSize: 11,
                                                fontWeight: FontWeight.w600,
                                                color: prod.disponible ? PKColors.okTexto : PKColors.secundario,
                                                fontFamily: 'DMSans',
                                              ),
                                            ),
                                          ),
                                        ],
                                      ),
                                    ],
                                  ),
                                ),
                                const SizedBox(width: PKSpacing.sm),
                                Row(
                                  mainAxisSize: MainAxisSize.min,
                                  children: [
                                    IconButton(
                                      icon: const Icon(Icons.edit_outlined, size: 20, color: PKColors.primario),
                                      visualDensity: VisualDensity.compact,
                                      padding: const EdgeInsets.all(6),
                                      constraints: const BoxConstraints(minWidth: 34, minHeight: 34),
                                      tooltip: 'Editar producto',
                                      onPressed: () => _abrirFormProducto(prod),
                                    ),
                                    const SizedBox(width: 2),
                                    IconButton(
                                      icon: const Icon(Icons.delete_outline, size: 20, color: PKColors.error),
                                      visualDensity: VisualDensity.compact,
                                      padding: const EdgeInsets.all(6),
                                      constraints: const BoxConstraints(minWidth: 34, minHeight: 34),
                                      tooltip: 'Eliminar producto',
                                      onPressed: () {
                                        showDialog(
                                          context: context,
                                          builder: (ctx) => AlertDialog(
                                            title: const Text('¿Eliminar producto?'),
                                            content: Text('¿Deseas eliminar "${prod.nombre}" de tu catálogo?'),
                                            actions: [
                                              TextButton(onPressed: () => Navigator.pop(ctx), child: const Text('Cancelar')),
                                              ElevatedButton(
                                                onPressed: () async {
                                                  Navigator.pop(ctx);
                                                  final ok = await tiendaProv.eliminarProducto(prod.id);
                                                  if (!context.mounted) return;
                                                  if (ok) {
                                                    pkSnackOk(context, 'Producto eliminado correctamente.');
                                                  } else {
                                                    pkSnackError(context, tiendaProv.error ?? 'No se pudo eliminar el producto.');
                                                  }
                                                },
                                                style: ElevatedButton.styleFrom(
                                                  backgroundColor: PKColors.error,
                                                  foregroundColor: PKColors.sobrePrimario,
                                                ),
                                                child: const Text('Eliminar'),
                                              ),
                                            ],
                                          ),
                                        );
                                      },
                                    ),
                                  ],
                                ),
                              ],
                            ),
                          ),
                        ),
                      ),
                    );
                  },
                ),

              const SizedBox(height: 80),
            ],
          ),
        ),
      ),
    );
  }
}

// ─── P14: Formulario de Tienda (Crear o Editar) ─────────────────────────────────
class FormTiendaScreen extends StatefulWidget {
  final Tienda? tienda;
  const FormTiendaScreen({super.key, this.tienda});

  @override
  State<FormTiendaScreen> createState() => _FormTiendaScreenState();
}

class _FormTiendaScreenState extends State<FormTiendaScreen> {
  final _nombreController = TextEditingController();
  final _descripcionController = TextEditingController();
  final _horarioController = TextEditingController();
  final _whatsappController = TextEditingController();
  final _horaAperturaController = TextEditingController();
  final _horaCierreController = TextEditingController();
  bool _recibiendoPedidos = true;
  List<int> _diasAtencion = [1, 2, 3, 4, 5];
  int? _cat1Id;
  int? _cat2Id;
  int? _puntoId;
  Uint8List? _logoBytes;
  String? _logoNombre;
  Uint8List? _deunaBytes;
  String? _deunaNombre;
  bool _eliminarDeuna = false;
  bool _guardando = false;

  @override
  void initState() {
    super.initState();
    WidgetsBinding.instance.addPostFrameCallback((_) {
      Provider.of<VitrinaProvider>(context, listen: false).cargarInicial();
    });

    if (widget.tienda != null) {
      _nombreController.text = widget.tienda!.nombre;
      _descripcionController.text = widget.tienda!.descripcion ?? '';
      _horarioController.text = widget.tienda!.horario ?? '';
      _whatsappController.text = widget.tienda!.whatsapp ?? '';
      _horaAperturaController.text = widget.tienda!.horaApertura ?? '';
      _horaCierreController.text = widget.tienda!.horaCierre ?? '';
      _recibiendoPedidos = widget.tienda!.recibiendoPedidos;
      if (widget.tienda!.diasAtencion != null) {
        _diasAtencion = List<int>.from(widget.tienda!.diasAtencion!);
      }
      _cat1Id = widget.tienda!.categoria1?.id;
      _cat2Id = widget.tienda!.categoria2?.id;
      _puntoId = widget.tienda!.puntoEntrega?.id;
    } else {
      WidgetsBinding.instance.addPostFrameCallback((_) {
        if (!mounted) return;
        final auth = Provider.of<AuthProvider>(context, listen: false);
        if (_whatsappController.text.isEmpty && (auth.usuario?.whatsapp ?? '').isNotEmpty) {
          _whatsappController.text = auth.usuario!.whatsapp!;
        }
      });
    }
  }

  @override
  void dispose() {
    _nombreController.dispose();
    _descripcionController.dispose();
    _horarioController.dispose();
    _whatsappController.dispose();
    _horaAperturaController.dispose();
    _horaCierreController.dispose();
    super.dispose();
  }

  Future<String?> _seleccionarHora(String valorActual) async {
    TimeOfDay inicial = const TimeOfDay(hour: 8, minute: 0);
    final limpio = valorActual.trim();
    if (limpio.isNotEmpty && limpio.contains(':')) {
      final partes = limpio.split(':');
      final h = int.tryParse(partes[0]);
      final m = partes.length > 1 ? int.tryParse(partes[1]) : 0;
      if (h != null && m != null && h >= 0 && h <= 23 && m >= 0 && m <= 59) {
        inicial = TimeOfDay(hour: h, minute: m);
      }
    }
    final elegida = await PKWheelTimePicker.mostrar(context, initialTime: inicial);
    if (elegida != null) {
      final hh = elegida.hour.toString().padLeft(2, '0');
      final mm = elegida.minute.toString().padLeft(2, '0');
      return '$hh:$mm';
    }
    return null;
  }

  void _guardar() async {
    final vitrina = Provider.of<VitrinaProvider>(context, listen: false);
    final tiendaProv = Provider.of<TiendaProvider>(context, listen: false);

    final nombre = _nombreController.text.trim();
    final whatsapp = _whatsappController.text.trim();

    if (nombre.length < 3) {
      pkSnackError(context, 'El nombre de la tienda debe tener al menos 3 caracteres.');
      return;
    }
    if (widget.tienda == null && whatsapp.isEmpty) {
      pkSnackError(context, 'Ingresa tu número de WhatsApp para recibir pedidos.');
      return;
    }

    final catId = _cat1Id ?? (vitrina.categorias.isNotEmpty ? vitrina.categorias.first.id : 1);
    final int? cat2Id = (_cat2Id != null && _cat2Id != catId) ? _cat2Id : null;
    final puntoId = _puntoId ?? (vitrina.puntosEntrega.isNotEmpty ? vitrina.puntosEntrega.first.id : 1);

    String? normalizarHora(String raw) {
      final t = raw.trim();
      if (t.isEmpty) return null;
      if (t.contains(':')) {
        final p = t.split(':');
        final h = int.tryParse(p[0]);
        final m = p.length > 1 ? int.tryParse(p[1]) : 0;
        if (h != null && m != null && h >= 0 && h <= 23 && m >= 0 && m <= 59) {
          return '${h.toString().padLeft(2, '0')}:${m.toString().padLeft(2, '0')}';
        }
      }
      return t;
    }

    setState(() => _guardando = true);
    final ok = await tiendaProv.guardarTienda(
      nombre: nombre,
      descripcion: _descripcionController.text.trim(),
      categoria1Id: catId,
      categoria2Id: cat2Id,
      puntoEntregaId: puntoId,
      horario: _horarioController.text.trim(),
      whatsapp: whatsapp,
      recibiendoPedidos: _recibiendoPedidos,
      diasAtencion: _diasAtencion,
      horaApertura: normalizarHora(_horaAperturaController.text),
      horaCierre: normalizarHora(_horaCierreController.text),
      esCreacion: widget.tienda == null,
    );

    if (!mounted) return;
    if (ok) {
      if (_logoBytes != null && _logoNombre != null) {
        try {
          await TiendaService.subirLogo(bytes: _logoBytes!, fileName: _logoNombre!);
        } catch (_) {}
      }
      if (_deunaBytes != null && _deunaNombre != null) {
        try {
          await TiendaService.subirDeunaQr(bytes: _deunaBytes!, fileName: _deunaNombre!);
        } catch (_) {}
      } else if (_eliminarDeuna && widget.tienda?.deunaQrUrl != null) {
        try {
          await TiendaService.eliminarDeunaQr();
        } catch (_) {}
      }
      try {
        await tiendaProv.cargarMiTienda();
      } catch (_) {}
      if (!mounted) return;
      setState(() => _guardando = false);
      pkSnackOk(
        context,
        widget.tienda == null
            ? '¡Tienda creada y publicada correctamente!'
            : '¡Información de la tienda actualizada correctamente!',
      );
      Navigator.pop(context);
    } else {
      setState(() => _guardando = false);
      pkSnackError(context, tiendaProv.error ?? 'Error al guardar.');
    }
  }

  @override
  Widget build(BuildContext context) {
    final vitrina = Provider.of<VitrinaProvider>(context);

    final selectedCatId = _cat1Id ?? (vitrina.categorias.isNotEmpty ? vitrina.categorias.first.id : null);
    final selectedPuntoId = _puntoId ?? (vitrina.puntosEntrega.isNotEmpty ? vitrina.puntosEntrega.first.id : null);

    return Scaffold(
      backgroundColor: PKColors.fondo,
      appBar: AppBar(title: Text(widget.tienda == null ? 'Crear mi tienda' : 'Editar tienda')),
      bottomNavigationBar: Container(
        padding: const EdgeInsets.all(PKSpacing.base),
        decoration: const BoxDecoration(
          color: PKColors.tarjeta,
          border: Border(top: BorderSide(color: PKColors.borde)),
          boxShadow: PKShadows.tarjeta,
        ),
        child: PKBotonPrimario(
          texto: widget.tienda == null ? AppStrings.btnCrearTienda : AppStrings.btnGuardarCambios,
          onPressed: _guardar,
        ),
      ),
      body: SingleChildScrollView(
        padding: const EdgeInsets.all(PKSpacing.base),
        child: Column(
          children: [
            PKTarjeta(
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Text('Información básica', style: PKTextStyles.tituloTarjeta),
                  const SizedBox(height: PKSpacing.base),
                  Center(
                    child: PKSelectorImagen(
                      etiqueta: 'Logo de la tienda (opcional)',
                      urlActual: widget.tienda?.logoUrl,
                      bytesIniciales: _logoBytes,
                      nombreArchivoInicial: _logoNombre,
                      altura: 110,
                      circular: true,
                      onImagenSeleccionada: (bytes, nombre) {
                        setState(() {
                          _logoBytes = bytes;
                          _logoNombre = nombre;
                        });
                      },
                    ),
                  ),
                  const SizedBox(height: PKSpacing.base),
                  PKCampoEtiquetado(
                    etiqueta: 'Nombre de la tienda *',
                    hint: 'Ej. Snacks & Dulces UTB',
                    controller: _nombreController,
                  ),
                  const SizedBox(height: PKSpacing.base),
                  PKCampoEtiquetado(
                    etiqueta: 'Descripción (opcional)',
                    hint: '¿Qué vendes o ofreces?',
                    maxLines: 2,
                    controller: _descripcionController,
                  ),
                ],
              ),
            ),

            const SizedBox(height: PKSpacing.base),

            PKTarjeta(
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Text('Ubicación y categoría', style: PKTextStyles.tituloTarjeta),
                  const SizedBox(height: PKSpacing.base),
                  Text('Categoría principal *', style: PKTextStyles.etiqueta),
                  const SizedBox(height: PKSpacing.xs),
                  DropdownButtonFormField<int>(
                    value: vitrina.categorias.any((c) => c.id == selectedCatId) ? selectedCatId : null,
                    items: vitrina.categorias
                        .map((c) => DropdownMenuItem<int>(value: c.id, child: Text(c.nombre, style: PKTextStyles.cuerpo)))
                        .toList(),
                    onChanged: (val) => setState(() {
                      _cat1Id = val;
                      if (_cat2Id == val) _cat2Id = null;
                    }),
                  ),
                  const SizedBox(height: PKSpacing.base),
                  Text('Segunda categoría (opcional)', style: PKTextStyles.etiqueta),
                  const SizedBox(height: PKSpacing.xs),
                  DropdownButtonFormField<int?>(
                    value: vitrina.categorias.any((c) => c.id == _cat2Id && c.id != selectedCatId) ? _cat2Id : null,
                    items: [
                      const DropdownMenuItem<int?>(value: null, child: Text('Ninguna', style: PKTextStyles.cuerpo)),
                      ...vitrina.categorias
                          .where((c) => c.id != selectedCatId)
                          .map((c) => DropdownMenuItem<int?>(value: c.id, child: Text(c.nombre, style: PKTextStyles.cuerpo))),
                    ],
                    onChanged: (val) => setState(() => _cat2Id = val),
                  ),
                  const SizedBox(height: PKSpacing.base),
                  Text('Punto de entrega preferido *', style: PKTextStyles.etiqueta),
                  const SizedBox(height: PKSpacing.xs),
                  if (vitrina.cargando && vitrina.puntosEntrega.isEmpty)
                    const Padding(
                      padding: EdgeInsets.symmetric(vertical: 8),
                      child: Text('Cargando puntos de entrega...', style: TextStyle(color: PKColors.secundario)),
                    )
                  else
                    DropdownButtonFormField<int>(
                      value: vitrina.puntosEntrega.any((p) => p.id == selectedPuntoId) ? selectedPuntoId : null,
                      hint: const Text('Selecciona un punto de entrega'),
                      items: vitrina.puntosEntrega
                          .map((p) => DropdownMenuItem<int>(
                                value: p.id,
                                child: Row(
                                  children: [
                                    const Icon(Icons.place_outlined, size: 16, color: PKColors.primario),
                                    const SizedBox(width: 6),
                                    Flexible(child: Text(p.nombre, style: PKTextStyles.cuerpo, overflow: TextOverflow.ellipsis)),
                                  ],
                                ),
                              ))
                          .toList(),
                      onChanged: (val) => setState(() => _puntoId = val),
                    ),
                ],
              ),
            ),

            const SizedBox(height: PKSpacing.base),

            PKTarjeta(
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Text('Contacto y horarios', style: PKTextStyles.tituloTarjeta),
                  const SizedBox(height: PKSpacing.base),
                  PKCampoEtiquetado(
                    etiqueta: 'Horario de atención (opcional)',
                    hint: 'Ej. Lun a Vie 09:00 - 14:00',
                    controller: _horarioController,
                  ),
                  const SizedBox(height: PKSpacing.base),
                  Row(
                    children: [
                      Expanded(
                        child: PKCampoEtiquetado(
                          etiqueta: 'Hora apertura',
                          hint: '08:00',
                          controller: _horaAperturaController,
                          readOnly: true,
                          onTap: () async {
                            final hora = await _seleccionarHora(_horaAperturaController.text);
                            if (hora != null) {
                              setState(() => _horaAperturaController.text = hora);
                            }
                          },
                          suffixIcon: _horaAperturaController.text.isNotEmpty
                              ? IconButton(
                                  icon: const Icon(Icons.clear, size: 18),
                                  onPressed: () => setState(() => _horaAperturaController.clear()),
                                )
                              : const Icon(Icons.access_time, size: 18, color: PKColors.secundario),
                        ),
                      ),
                      const SizedBox(width: PKSpacing.md),
                      Expanded(
                        child: PKCampoEtiquetado(
                          etiqueta: 'Hora cierre',
                          hint: '18:00',
                          controller: _horaCierreController,
                          readOnly: true,
                          onTap: () async {
                            final hora = await _seleccionarHora(_horaCierreController.text);
                            if (hora != null) {
                              setState(() => _horaCierreController.text = hora);
                            }
                          },
                          suffixIcon: _horaCierreController.text.isNotEmpty
                              ? IconButton(
                                  icon: const Icon(Icons.clear, size: 18),
                                  onPressed: () => setState(() => _horaCierreController.clear()),
                                )
                              : const Icon(Icons.access_time, size: 18, color: PKColors.secundario),
                        ),
                      ),
                    ],
                  ),
                  const SizedBox(height: PKSpacing.base),
                  Text('Días de atención en campus', style: PKTextStyles.etiqueta),
                  const SizedBox(height: PKSpacing.xs),
                  Wrap(
                    spacing: 6,
                    runSpacing: 4,
                    children: [
                      for (final entry in {1: 'Lun', 2: 'Mar', 3: 'Mié', 4: 'Jue', 5: 'Vie', 6: 'Sáb', 7: 'Dom'}.entries)
                        FilterChip(
                          label: Text(entry.value, style: const TextStyle(fontSize: 12, fontFamily: 'DMSans')),
                          selected: _diasAtencion.contains(entry.key),
                          onSelected: (sel) {
                            setState(() {
                              if (sel) {
                                _diasAtencion.add(entry.key);
                              } else {
                                _diasAtencion.remove(entry.key);
                              }
                            });
                          },
                        ),
                    ],
                  ),
                  const SizedBox(height: PKSpacing.base),
                  PKCampoEtiquetado(
                    etiqueta: 'WhatsApp para recibir pedidos *',
                    hint: 'Ej. 0987654321',
                    keyboardType: TextInputType.phone,
                    controller: _whatsappController,
                  ),
                  const SizedBox(height: PKSpacing.base),
                  SwitchListTile(
                    contentPadding: EdgeInsets.zero,
                    title: const Text('Recibiendo pedidos', style: TextStyle(fontWeight: FontWeight.w600, fontFamily: 'DMSans')),
                    subtitle: const Text('Desactívalo si deseas pausar la tienda temporalmente.', style: TextStyle(fontSize: 12, color: PKColors.secundario, fontFamily: 'DMSans')),
                    value: _recibiendoPedidos,
                    activeColor: PKColors.primario,
                    onChanged: (val) => setState(() => _recibiendoPedidos = val),
                  ),
                ],
              ),
            ),

            const SizedBox(height: PKSpacing.base),

            PKTarjeta(
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Text('Cobro con Deuna', style: PKTextStyles.tituloTarjeta),
                  const SizedBox(height: PKSpacing.xs),
                  Text(
                    'Solo lo verá quien te haga un pedido y elija pagar con Deuna. No aparece en tu tienda.',
                    style: PKTextStyles.etiqueta.copyWith(color: PKColors.secundario),
                  ),
                  const SizedBox(height: PKSpacing.base),
                  Center(
                    child: PKSelectorImagen(
                      etiqueta: 'Mi QR de Deuna (opcional)',
                      urlActual: widget.tienda?.deunaQrUrl,
                      bytesIniciales: _deunaBytes,
                      nombreArchivoInicial: _deunaNombre,
                      altura: 160,
                      circular: false,
                      onImagenSeleccionada: (bytes, nombre) {
                        setState(() {
                          _deunaBytes = bytes;
                          _deunaNombre = nombre;
                          _eliminarDeuna = false;
                        });
                      },
                    ),
                  ),
                  if (widget.tienda?.deunaQrUrl != null || _deunaBytes != null) ...[
                    const SizedBox(height: PKSpacing.xs),
                    Center(
                      child: TextButton.icon(
                        onPressed: () {
                          setState(() {
                            _deunaBytes = null;
                            _deunaNombre = null;
                            _eliminarDeuna = true;
                          });
                        },
                        icon: const Icon(Icons.delete_outline, size: 18, color: PKColors.error),
                        label: const Text('Eliminar QR de Deuna', style: TextStyle(color: PKColors.error)),
                      ),
                    ),
                  ],
                ],
              ),
            ),

            const SizedBox(height: PKSpacing.xxl),
          ],
        ),
      ),
    );
  }
}

// ─── P16: Formulario de Producto (Crear o Editar) ──────────────────────────────
class FormProductoScreen extends StatefulWidget {
  /// Si se pasa [productoExistente], la pantalla funciona en modo edición.
  final Producto? productoExistente;
  const FormProductoScreen({super.key, this.productoExistente});

  @override
  State<FormProductoScreen> createState() => _FormProductoScreenState();
}

class _FormProductoScreenState extends State<FormProductoScreen> {
  final _nombreController = TextEditingController();
  final _descController = TextEditingController();
  final _precioController = TextEditingController();
  final _precioDescuentoController = TextEditingController();
  Uint8List? _fotoBytes;
  String? _fotoNombre;
  bool _guardando = false;
  bool _disponible = true;
  bool _descuentoActivo = false;

  bool get _esEdicion => widget.productoExistente != null;

  @override
  void initState() {
    super.initState();
    if (_esEdicion) {
      final p = widget.productoExistente!;
      _nombreController.text = p.nombre;
      _descController.text = p.descripcion ?? '';
      _precioController.text = p.precio.toStringAsFixed(2);
      if (p.precioDescuento != null && p.precioDescuento! > 0) {
        _precioDescuentoController.text = p.precioDescuento!.toStringAsFixed(2);
        _descuentoActivo = p.descuentoActivo;
      }
      _disponible = p.disponible;
    }
  }

  @override
  void dispose() {
    _nombreController.dispose();
    _descController.dispose();
    _precioController.dispose();
    _precioDescuentoController.dispose();
    super.dispose();
  }

  void _guardar() async {
    final precio = double.tryParse(_precioController.text.trim().replaceAll(',', '.')) ?? 0.0;
    final nombre = _nombreController.text.trim();
    final precioDesc = double.tryParse(_precioDescuentoController.text.trim().replaceAll(',', '.'));
    final tieneDescuento = _descuentoActivo && precioDesc != null && precioDesc > 0 && precioDesc < precio;

    if (nombre.isEmpty) {
      pkSnackError(context, 'Ingresa el nombre del producto.');
      return;
    }
    if (nombre.length < 3) {
      pkSnackError(context, 'El nombre debe tener al menos 3 caracteres.');
      return;
    }
    if (precio <= 0) {
      pkSnackError(context, 'Ingresa un precio mayor a \$0.00.');
      return;
    }

    setState(() => _guardando = true);
    final tiendaProv = Provider.of<TiendaProvider>(context, listen: false);

    try {
      if (_esEdicion) {
        // Modo edición: actualizar datos y, si hay nueva foto, reemplazarla
        final prod = await TiendaService.actualizarProducto(
          widget.productoExistente!.id,
          nombre: nombre,
          descripcion: _descController.text.trim(),
          precio: precio,
          precioDescuento: tieneDescuento ? precioDesc : null,
          descuentoActivo: tieneDescuento,
          disponible: _disponible,
        );

        if (_fotoBytes != null && _fotoNombre != null) {
          try {
            await TiendaService.subirFotoProducto(
              prod.id,
              bytes: _fotoBytes!,
              fileName: _fotoNombre!,
              reemplazar: true,
            );
          } catch (e) {
            debugPrint('Error al subir foto: $e');
          }
        }
      } else {
        // Modo creación
        final prod = await TiendaService.crearProducto(
          nombre: nombre,
          descripcion: _descController.text.trim(),
          precio: precio,
          precioDescuento: tieneDescuento ? precioDesc : null,
          descuentoActivo: tieneDescuento,
          disponible: _disponible,
        );

        if (_fotoBytes != null && _fotoNombre != null) {
          try {
            await TiendaService.subirFotoProducto(
              prod.id,
              bytes: _fotoBytes!,
              fileName: _fotoNombre!,
            );
          } catch (e) {
            debugPrint('Error al subir foto: $e');
          }
        }
      }

      await tiendaProv.cargarMiTienda();

      if (!mounted) return;
      setState(() => _guardando = false);
      Navigator.pop(context, true);
      pkSnackOk(context, _esEdicion ? 'Producto actualizado correctamente.' : 'Producto publicado con éxito.');
    } catch (e) {
      if (!mounted) return;
      setState(() => _guardando = false);
      pkSnackError(context, e.toString());
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: PKColors.fondo,
      appBar: AppBar(title: Text(_esEdicion ? 'Editar Producto' : 'Nuevo Producto')),
      bottomNavigationBar: Container(
        padding: const EdgeInsets.all(PKSpacing.base),
        decoration: const BoxDecoration(
          color: PKColors.tarjeta,
          border: Border(top: BorderSide(color: PKColors.borde)),
          boxShadow: PKShadows.tarjeta,
        ),
        child: PKBotonPrimario(
          texto: _esEdicion ? 'Guardar Cambios' : 'Publicar Producto',
          cargando: _guardando,
          onPressed: _guardando ? null : _guardar,
        ),
      ),
      body: SingleChildScrollView(
        padding: const EdgeInsets.all(PKSpacing.base),
        child: PKTarjeta(
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              Text('Detalles del producto', style: PKTextStyles.tituloTarjeta),
              const SizedBox(height: PKSpacing.base),
              PKSelectorImagen(
                etiqueta: _esEdicion
                    ? 'Reemplazar foto (opcional)'
                    : 'Foto del producto (opcional)',
                urlActual: _esEdicion ? widget.productoExistente!.primeraFotoUrl : null,
                bytesIniciales: _fotoBytes,
                nombreArchivoInicial: _fotoNombre,
                altura: 140,
                onImagenSeleccionada: (bytes, nombre) {
                  setState(() {
                    _fotoBytes = bytes;
                    _fotoNombre = nombre;
                  });
                },
              ),
              const SizedBox(height: PKSpacing.base),
              PKCampoEtiquetado(
                etiqueta: 'Nombre del producto *',
                hint: 'Ej. Brownie de chocolate',
                controller: _nombreController,
              ),
              const SizedBox(height: PKSpacing.base),
              PKCampoEtiquetado(
                etiqueta: 'Precio en dólares (\$)*',
                hint: '1.25',
                keyboardType: const TextInputType.numberWithOptions(decimal: true),
                controller: _precioController,
              ),
              const SizedBox(height: PKSpacing.base),
              Row(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Expanded(
                    child: PKCampoEtiquetado(
                      etiqueta: 'Precio con descuento (\$)',
                      hint: 'Ej. 0.99',
                      keyboardType: const TextInputType.numberWithOptions(decimal: true),
                      controller: _precioDescuentoController,
                    ),
                  ),
                  const SizedBox(width: PKSpacing.md),
                  Expanded(
                    child: Padding(
                      padding: const EdgeInsets.only(top: 24),
                      child: SwitchListTile(
                        contentPadding: EdgeInsets.zero,
                        title: const Text('Activar oferta', style: TextStyle(fontSize: 13, fontWeight: FontWeight.w600, fontFamily: 'DMSans')),
                        value: _descuentoActivo,
                        activeColor: PKColors.primario,
                        onChanged: (val) => setState(() => _descuentoActivo = val),
                      ),
                    ),
                  ),
                ],
              ),
              const SizedBox(height: PKSpacing.base),
              PKCampoEtiquetado(
                etiqueta: 'Descripción (opcional)',
                hint: 'Ingredientes, tamaño o detalles',
                maxLines: 3,
                controller: _descController,
              ),
              const SizedBox(height: PKSpacing.base),
              Container(
                decoration: BoxDecoration(
                  color: PKColors.fondo,
                  borderRadius: PKRadii.botonAll,
                  border: Border.all(color: PKColors.borde),
                ),
                child: Material(
                  color: Colors.transparent,
                  child: SwitchListTile(
                    contentPadding: const EdgeInsets.symmetric(horizontal: PKSpacing.md, vertical: 2),
                    title: const Text(
                      'Disponible para venta',
                      style: TextStyle(fontWeight: FontWeight.w600, fontFamily: 'DMSans'),
                    ),
                    subtitle: Text(
                      _disponible
                          ? 'Los estudiantes podrán ver y ordenar este producto'
                          : 'Marcado temporalmente como agotado',
                      style: PKTextStyles.etiqueta,
                    ),
                    value: _disponible,
                    activeColor: PKColors.primario,
                    onChanged: (val) => setState(() => _disponible = val),
                  ),
                ),
              ),
            ],
          ),
        ),
      ),
    );
  }
}

// ─── P17: Pedidos de mi Tienda (Vendedor) ──────────────────────────────────────
class PedidosTiendaScreen extends StatefulWidget {
  const PedidosTiendaScreen({super.key});

  @override
  State<PedidosTiendaScreen> createState() => _PedidosTiendaScreenState();
}

class _PedidosTiendaScreenState extends State<PedidosTiendaScreen> {
  List<Pedido> _pedidos = [];
  bool _cargando = true;
  String _filtroEstado = 'todos';
  // Controladores de texto: uno por código de pedido (para el campo de ingreso del código de entrega)
  final Map<String, TextEditingController> _codigoControllers = {};
  final Map<String, bool> _confirmando = {};

  int get _countTodos => _pedidos.length;
  int get _countPendientes => _pedidos.where((p) => p.esPendiente).length;
  int get _countEntregados => _pedidos.where((p) => p.esEntregado).length;
  int get _countCancelados => _pedidos.where((p) => p.esCancelado).length;
  int get _countVencidos => _pedidos.where((p) => p.esVencido).length;

  List<Pedido> get _pedidosFiltrados {
    if (_filtroEstado == 'todos') return _pedidos;
    return _pedidos.where((p) => p.estado.toLowerCase() == _filtroEstado).toList();
  }

  String _nombreFiltro(String f) {
    switch (f) {
      case 'pendiente':
        return 'Pendientes';
      case 'entregado':
        return 'Entregados';
      case 'cancelado':
        return 'Cancelados';
      case 'vencido':
        return 'Vencidos';
      default:
        return 'Todos';
    }
  }

  @override
  void initState() {
    super.initState();
    _cargar();
  }

  @override
  void dispose() {
    for (final c in _codigoControllers.values) {
      c.dispose();
    }
    super.dispose();
  }

  void _cargar() async {
    setState(() => _cargando = true);
    try {
      final list = await PedidoService.getPedidosTienda();
      for (final p in list) {
        _codigoControllers.putIfAbsent(p.codigo, () => TextEditingController());
      }
      setState(() {
        _pedidos = list;
        _cargando = false;
      });
    } catch (_) {
      setState(() => _cargando = false);
    }
  }

  Future<void> _confirmarEntrega(Pedido p, [String? codigoManual]) async {
    final controller = _codigoControllers.putIfAbsent(p.codigo, () => TextEditingController());
    var codigo = (codigoManual ?? controller.text).trim();

    // Tramo 2: Soporte para URL con ?c=1234, payload QR "PK:CODIGO:1234" o 4 dígitos directos
    final regexUrl = RegExp(r'[?&]c=(\d{4})');
    final matchUrl = regexUrl.firstMatch(codigo);
    if (matchUrl != null) {
      codigo = matchUrl.group(1)!;
    } else if (codigo.contains(':')) {
      final partes = codigo.split(':');
      codigo = partes.last.trim();
    }

    if (codigo.length != 4 || !RegExp(r'^\d{4}$').hasMatch(codigo)) {
      pkSnackError(context, 'El código debe tener exactamente 4 dígitos numéricos.');
      return;
    }

    setState(() => _confirmando[p.codigo] = true);
    try {
      await PedidoService.confirmarEntrega(p.codigo, codigo);
      controller.clear();
      if (!mounted) return;
      pkSnackOk(context, '¡Pedido #${p.codigo} marcado como entregado!');
      _cargar();
    } catch (e) {
      if (!mounted) return;
      pkSnackError(context, e.toString());
    } finally {
      if (mounted) setState(() => _confirmando[p.codigo] = false);
    }
  }

  void _mostrarDialogoCodigo(Pedido p) {
    final dialogController = TextEditingController();
    showDialog(
      context: context,
      builder: (ctx) => AlertDialog(
        shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(16)),
        title: Row(
          children: [
            const Icon(Icons.pin_outlined, color: PKColors.primario),
            const SizedBox(width: 8),
            Expanded(
              child: Text(
                'Confirmar #${p.codigo}',
                style: const TextStyle(fontWeight: FontWeight.bold, fontSize: 17, fontFamily: 'DMSans'),
              ),
            ),
          ],
        ),
        content: Column(
          mainAxisSize: MainAxisSize.min,
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Text(
              'Ingresa el código de 4 dígitos o escanea el QR del comprador (${p.nombreComprador ?? "Estudiante"}):',
              style: PKTextStyles.cuerpo,
            ),
            const SizedBox(height: PKSpacing.base),
            TextField(
              controller: dialogController,
              autofocus: true,
              keyboardType: TextInputType.text,
              textAlign: TextAlign.center,
              style: const TextStyle(
                fontSize: 24,
                letterSpacing: 4,
                fontWeight: FontWeight.w800,
                color: PKColors.primario,
                fontFamily: 'DMSans',
              ),
              decoration: InputDecoration(
                hintText: '0000',
                counterText: '',
                contentPadding: const EdgeInsets.symmetric(vertical: PKSpacing.md, horizontal: PKSpacing.base),
                border: OutlineInputBorder(borderRadius: BorderRadius.circular(12), borderSide: const BorderSide(color: PKColors.borde)),
                focusedBorder: OutlineInputBorder(borderRadius: BorderRadius.circular(12), borderSide: const BorderSide(color: PKColors.primario, width: 2)),
              ),
            ),
          ],
        ),
        actions: [
          TextButton(
            onPressed: () => Navigator.pop(ctx),
            child: const Text('Cancelar', style: TextStyle(color: PKColors.secundario)),
          ),
          ElevatedButton(
            onPressed: () {
              var code = dialogController.text.trim();
              if (code.contains(':')) {
                code = code.split(':').last.trim();
              }
              if (code.length != 4) {
                pkSnackError(context, 'Ingresa los 4 dígitos numéricos o código QR.');
                return;
              }
              Navigator.pop(ctx);
              _confirmarEntrega(p, code);
            },
            style: ElevatedButton.styleFrom(
              backgroundColor: PKColors.primario,
              foregroundColor: PKColors.sobrePrimario,
              shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(10)),
              padding: const EdgeInsets.symmetric(horizontal: 16, vertical: 10),
            ),
            child: const Row(
              mainAxisSize: MainAxisSize.min,
              children: [
                Icon(Icons.check_circle_outline_rounded, size: 18),
                SizedBox(width: 6),
                Text('Confirmar entrega', style: TextStyle(fontWeight: FontWeight.bold)),
              ],
            ),
          ),
        ],
      ),
    );
  }

  Future<void> _cancelarPedido(Pedido p) async {
    final confirmar = await showDialog<bool>(
      context: context,
      builder: (ctx) => AlertDialog(
        title: const Text('¿Cancelar pedido?'),
        content: Text('¿Deseas cancelar el pedido #${p.codigo}? El comprador verá que fue cancelado.'),
        actions: [
          TextButton(onPressed: () => Navigator.pop(ctx, false), child: const Text('Volver')),
          ElevatedButton(
            onPressed: () => Navigator.pop(ctx, true),
            style: ElevatedButton.styleFrom(
              backgroundColor: PKColors.error,
              foregroundColor: PKColors.sobrePrimario,
            ),
            child: const Text('Cancelar pedido'),
          ),
        ],
      ),
    );

    if (confirmar != true) return;

    try {
      await PedidoService.cancelarPedidoVendedor(p.codigo);
      if (!mounted) return;
      pkSnackOk(context, 'Pedido cancelado.');
      _cargar();
    } catch (e) {
      if (!mounted) return;
      pkSnackError(context, e.toString());
    }
  }

  Widget _buildFiltrosEstado() {
    final opciones = [
      {'id': 'todos', 'label': 'Todos', 'count': _countTodos},
      {'id': 'pendiente', 'label': 'Pendientes', 'count': _countPendientes},
      {'id': 'entregado', 'label': 'Entregados', 'count': _countEntregados},
      {'id': 'cancelado', 'label': 'Cancelados', 'count': _countCancelados},
      {'id': 'vencido', 'label': 'Vencidos', 'count': _countVencidos},
    ];

    return Container(
      height: 48,
      color: PKColors.tarjeta,
      padding: const EdgeInsets.symmetric(vertical: 6),
      child: ListView.separated(
        scrollDirection: Axis.horizontal,
        padding: const EdgeInsets.symmetric(horizontal: PKSpacing.base),
        itemCount: opciones.length,
        separatorBuilder: (_, __) => const SizedBox(width: 8),
        itemBuilder: (context, i) {
          final opt = opciones[i];
          final id = opt['id'] as String;
          final label = opt['label'] as String;
          final count = opt['count'] as int;
          final activo = _filtroEstado == id;

          return InkWell(
            borderRadius: BorderRadius.circular(20),
            onTap: () => setState(() => _filtroEstado = id),
            child: AnimatedContainer(
              duration: const Duration(milliseconds: 150),
              padding: const EdgeInsets.symmetric(horizontal: 12, vertical: 4),
              decoration: BoxDecoration(
                color: activo ? PKColors.primario : PKColors.fondo,
                borderRadius: BorderRadius.circular(20),
                border: Border.all(
                  color: activo ? PKColors.primario : PKColors.borde,
                ),
              ),
              child: Row(
                mainAxisSize: MainAxisSize.min,
                children: [
                  Text(
                    label,
                    style: TextStyle(
                      fontSize: 13,
                      fontWeight: activo ? FontWeight.bold : FontWeight.w500,
                      color: activo ? PKColors.sobrePrimario : PKColors.titulo,
                      fontFamily: 'DMSans',
                    ),
                  ),
                  const SizedBox(width: 5),
                  Container(
                    padding: const EdgeInsets.symmetric(horizontal: 6, vertical: 1),
                    decoration: BoxDecoration(
                      color: activo
                          ? Colors.white.withOpacity(0.25)
                          : PKColors.borde.withOpacity(0.5),
                      borderRadius: BorderRadius.circular(10),
                    ),
                    child: Text(
                      '$count',
                      style: TextStyle(
                        fontSize: 11,
                        fontWeight: FontWeight.bold,
                        color: activo ? PKColors.sobrePrimario : PKColors.secundario,
                        fontFamily: 'DMSans',
                      ),
                    ),
                  ),
                ],
              ),
            ),
          );
        },
      ),
    );
  }

  @override
  Widget build(BuildContext context) {
    final filtrados = _pedidosFiltrados;

    return Scaffold(
      backgroundColor: PKColors.fondo,
      appBar: AppBar(title: const Text('Pedidos Recibidos')),
      body: Column(
        children: [
          _buildFiltrosEstado(),
          const Divider(height: 1, thickness: 1, color: PKColors.borde),
          Expanded(
            child: RefreshIndicator(
              color: PKColors.primario,
              onRefresh: () async => _cargar(),
              child: _cargando
                  ? const PKCargandoMascota(mensaje: 'Cargando pedidos de tu tienda...')
                  : _pedidos.isEmpty
                      ? const PKEstadoVacio(
                          icono: Icons.inbox_outlined,
                          titulo: 'Sin pedidos recibidos',
                          subtitulo: AppStrings.emptyPedidosTienda,
                        )
                      : filtrados.isEmpty
                          ? PKEstadoVacio(
                              icono: Icons.filter_list_off,
                              titulo: 'Sin pedidos ${_nombreFiltro(_filtroEstado).toLowerCase()}',
                              subtitulo: 'No se encontraron pedidos de tu tienda en este estado.',
                              botonTexto: 'Ver todos',
                              onBoton: () => setState(() => _filtroEstado = 'todos'),
                            )
                          : ListView.builder(
                              padding: const EdgeInsets.all(PKSpacing.base),
                              itemCount: filtrados.length,
                              itemBuilder: (context, index) {
                                final p = filtrados[index];
                      final controller = _codigoControllers.putIfAbsent(p.codigo, () => TextEditingController());
                      final confirmando = _confirmando[p.codigo] ?? false;
                      return Container(
                        margin: const EdgeInsets.only(bottom: PKSpacing.md),
                        child: PKTarjeta(
                          child: Column(
                            crossAxisAlignment: CrossAxisAlignment.start,
                            children: [
                              Row(
                                mainAxisAlignment: MainAxisAlignment.spaceBetween,
                                children: [
                                  Text(
                                    '#${p.codigo}',
                                    style: PKTextStyles.tituloTarjeta,
                                  ),
                                  PKPastillaEstado(estado: estadoFromString(p.estado)),
                                ],
                              ),
                              if (p.pasoHora) ...[
                                const SizedBox(height: PKSpacing.xs),
                                Container(
                                  width: double.infinity,
                                  padding: const EdgeInsets.all(PKSpacing.sm),
                                  decoration: BoxDecoration(
                                    color: PKColors.avisoFondo,
                                    borderRadius: BorderRadius.circular(8),
                                    border: Border.all(color: PKColors.alerta),
                                  ),
                                  child: Column(
                                    crossAxisAlignment: CrossAxisAlignment.start,
                                    children: [
                                      const Text(
                                        'Pasó la hora de entrega',
                                        style: TextStyle(
                                          fontSize: 12,
                                          fontWeight: FontWeight.bold,
                                          color: PKColors.avisoTextoOscuro,
                                          fontFamily: 'DMSans',
                                        ),
                                      ),
                                      const SizedBox(height: 2),
                                      Text(
                                        'Confirma la entrega o cancela antes de que venza el ${p.venceEnFormateado}.',
                                        style: const TextStyle(
                                          fontSize: 11,
                                          fontWeight: FontWeight.w500,
                                          color: PKColors.avisoTextoOscuro,
                                          fontFamily: 'DMSans',
                                        ),
                                      ),
                                    ],
                                  ),
                                ),
                              ],
                              if (p.esVencido) ...[
                                const SizedBox(height: PKSpacing.xs),
                                Container(
                                  width: double.infinity,
                                  padding: const EdgeInsets.all(PKSpacing.sm),
                                  decoration: BoxDecoration(
                                    color: PKColors.errorFondo,
                                    borderRadius: BorderRadius.circular(8),
                                    border: Border.all(color: PKColors.notificacion),
                                  ),
                                  child: const Text(
                                    'Este pedido venció porque no se confirmó la entrega. Ya no se puede cambiar. Si fue un error, escribe al equipo.',
                                    style: TextStyle(
                                      fontSize: 12,
                                      fontWeight: FontWeight.w600,
                                      color: PKColors.notificacion,
                                      fontFamily: 'DMSans',
                                    ),
                                  ),
                                ),
                              ],
                              const SizedBox(height: PKSpacing.xs),
                              Text('Comprador: ${p.nombreComprador ?? "Estudiante"}', style: PKTextStyles.etiqueta),
                              if (p.creadoEn != null && p.creadoEn!.isNotEmpty) ...[
                                const SizedBox(height: 2),
                                PKInfoLinea(icono: Icons.calendar_today_outlined, texto: 'Realizado el: ${p.fechaHoraCreacionFormateada}'),
                              ],
                              if (p.horaEntrega != null && p.horaEntrega!.isNotEmpty) ...[
                                const SizedBox(height: 2),
                                PKInfoLinea(icono: Icons.schedule_outlined, texto: 'Entrega: ${p.fechaHoraEntregaFormateada}'),
                              ],
                              if (p.compradorEstrellas != null) ...[
                                const SizedBox(height: 2),
                                PKInfoLinea(
                                  icono: Icons.star_rounded,
                                  iconColor: PKColors.amarilloDorado,
                                  texto: 'Comprador: ${(p.compradorEstrellas!['promedio'] as num).toStringAsFixed(1)} (${p.compradorEstrellas!['total']} pedidos)',
                                  style: PKTextStyles.etiqueta.copyWith(color: PKColors.amarilloDorado, fontWeight: FontWeight.w700),
                                ),
                              ] else ...[
                                const SizedBox(height: 2),
                                PKInfoLinea(
                                  icono: Icons.star_outline_rounded,
                                  iconColor: PKColors.secundario,
                                  texto: 'Comprador nuevo',
                                  style: PKTextStyles.etiqueta.copyWith(color: PKColors.secundario),
                                ),
                              ],
                              Text('Total: \$${p.total.toStringAsFixed(2)} • Pago: ${p.formaPago}', style: PKTextStyles.cuerpo.copyWith(fontWeight: FontWeight.w600)),
                              if (p.puntoEntrega != null) ...[
                                const SizedBox(height: 2),
                                PKInfoLinea(icono: Icons.place_outlined, texto: 'Entrega: ${p.puntoEntrega}'),
                              ],
                              if (p.items.isNotEmpty) ...[
                                const SizedBox(height: PKSpacing.xs),
                                ...p.items.map((item) => Text(
                                  '• ${item.cantidad}x ${item.nombreProducto} (\$${item.subtotal.toStringAsFixed(2)})',
                                  style: PKTextStyles.etiqueta.copyWith(color: PKColors.secundario),
                                )),
                              ],
                              if (p.esPendiente) ...[
                                const SizedBox(height: PKSpacing.base),
                                if (p.codigoBloqueado)
                                  Container(
                                    padding: const EdgeInsets.all(PKSpacing.sm),
                                    decoration: BoxDecoration(
                                      color: PKColors.errorFondo,
                                      borderRadius: BorderRadius.circular(8),
                                      border: Border.all(color: PKColors.notificacion),
                                    ),
                                    child: const Row(
                                      children: [
                                        Icon(Icons.lock_outline, color: PKColors.notificacion, size: 18),
                                        SizedBox(width: 8),
                                        Expanded(
                                          child: Text(
                                            'Código bloqueado tras 5 intentos fallidos. Contacta al administrador.',
                                            style: TextStyle(color: PKColors.notificacion, fontSize: 12, fontWeight: FontWeight.bold),
                                          ),
                                        ),
                                      ],
                                    ),
                                  )
                                else
                                  Container(
                                    padding: const EdgeInsets.all(PKSpacing.md),
                                    decoration: BoxDecoration(
                                      color: PKColors.fondo,
                                      borderRadius: BorderRadius.circular(12),
                                      border: Border.all(color: PKColors.borde, width: 1.5),
                                    ),
                                    child: Column(
                                      crossAxisAlignment: CrossAxisAlignment.start,
                                      children: [
                                        Row(
                                          children: [
                                            const Icon(Icons.qr_code_scanner_rounded, size: 17, color: PKColors.primario),
                                            const SizedBox(width: 6),
                                            Text(
                                              'Confirmar entrega con QR o código',
                                              style: PKTextStyles.etiqueta.copyWith(
                                                fontWeight: FontWeight.w800,
                                                color: PKColors.primario,
                                              ),
                                            ),
                                          ],
                                        ),
                                        const SizedBox(height: 4),
                                        Text(
                                          'Escanea el QR del comprador con la cámara de tu celular, o ingresa los 4 dígitos que él ve en su pantalla:',
                                          style: PKTextStyles.etiqueta.copyWith(color: PKColors.secundario, fontSize: 12),
                                        ),
                                        const SizedBox(height: PKSpacing.sm),
                                        Row(
                                          children: [
                                            Expanded(
                                              child: TextField(
                                                controller: controller,
                                                keyboardType: TextInputType.number,
                                                inputFormatters: [
                                                  FilteringTextInputFormatter.digitsOnly,
                                                  LengthLimitingTextInputFormatter(4),
                                                ],
                                                maxLength: 4,
                                                textAlign: TextAlign.center,
                                                textInputAction: TextInputAction.done,
                                                onSubmitted: (_) => _confirmarEntrega(p),
                                                style: const TextStyle(
                                                  fontSize: 22,
                                                  letterSpacing: 6,
                                                  fontWeight: FontWeight.w800,
                                                  color: PKColors.primario,
                                                  fontFamily: 'DMSans',
                                                ),
                                                decoration: InputDecoration(
                                                  hintText: '0000',
                                                  hintStyle: const TextStyle(letterSpacing: 6, color: PKColors.borde),
                                                  counterText: '',
                                                  fillColor: PKColors.tarjeta,
                                                  filled: true,
                                                  contentPadding: const EdgeInsets.symmetric(
                                                    vertical: PKSpacing.sm,
                                                    horizontal: PKSpacing.base,
                                                  ),
                                                  border: OutlineInputBorder(
                                                    borderRadius: BorderRadius.circular(10),
                                                    borderSide: const BorderSide(color: PKColors.borde),
                                                  ),
                                                  focusedBorder: OutlineInputBorder(
                                                    borderRadius: BorderRadius.circular(10),
                                                    borderSide: const BorderSide(color: PKColors.primario, width: 2),
                                                  ),
                                                ),
                                              ),
                                            ),
                                            const SizedBox(width: PKSpacing.sm),
                                            ElevatedButton(
                                              onPressed: confirmando ? null : () => _confirmarEntrega(p),
                                              style: ElevatedButton.styleFrom(
                                                backgroundColor: PKColors.primario,
                                                foregroundColor: PKColors.sobrePrimario,
                                                elevation: 1,
                                                shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(10)),
                                                padding: const EdgeInsets.symmetric(
                                                  horizontal: PKSpacing.base,
                                                  vertical: PKSpacing.md,
                                                ),
                                              ),
                                              child: confirmando
                                                  ? const SizedBox(
                                                      width: 20,
                                                      height: 20,
                                                      child: CircularProgressIndicator(
                                                        strokeWidth: 2,
                                                        color: PKColors.sobrePrimario,
                                                      ),
                                                    )
                                                  : const Text(
                                                      'Confirmar\nentrega',
                                                      textAlign: TextAlign.center,
                                                      style: TextStyle(fontWeight: FontWeight.bold),
                                                    ),
                                            ),
                                          ],
                                        ),
                                        const SizedBox(height: 6),
                                        Center(
                                          child: TextButton.icon(
                                            onPressed: () => _mostrarDialogoCodigo(p),
                                            icon: const Icon(Icons.open_in_full, size: 14, color: PKColors.primario),
                                            label: const Text(
                                              '¿Problemas con el teclado? Toca aquí',
                                              style: TextStyle(fontSize: 12, fontWeight: FontWeight.w600, color: PKColors.primario),
                                            ),
                                          ),
                                        ),
                                      ],
                                    ),
                                  ),
                                const SizedBox(height: PKSpacing.sm),
                                OutlinedButton.icon(
                                  icon: const Icon(Icons.close, size: 16),
                                  label: const Text('Cancelar pedido'),
                                  onPressed: () => _cancelarPedido(p),
                                  style: OutlinedButton.styleFrom(
                                    foregroundColor: PKColors.error,
                                    side: const BorderSide(color: PKColors.error),
                                    shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(8)),
                                  ),
                                ),
                              ],
                              if (p.esEntregado) ...[
                              const SizedBox(height: PKSpacing.sm),
                              if (p.calificacionDada != null)
                                PKInfoLinea(
                                  icono: Icons.star_rounded,
                                  iconColor: PKColors.amarilloDorado,
                                  texto: 'Calificaste al comprador con ${p.calificacionDada} estrellas',
                                  style: PKTextStyles.etiqueta.copyWith(color: PKColors.amarilloDorado, fontWeight: FontWeight.w700),
                                ),
                              if (p.calificacionRecibida != null)
                                PKInfoLinea(
                                  icono: Icons.star_rounded,
                                  iconColor: PKColors.primario,
                                  texto: 'Calificación recibida: ${p.calificacionRecibida} estrellas',
                                  style: PKTextStyles.etiqueta.copyWith(color: PKColors.primario, fontWeight: FontWeight.w600),
                                ),
                              if (p.puedeCalificar) ...[
                                const SizedBox(height: PKSpacing.xs),
                                OutlinedButton.icon(
                                  onPressed: () async {
                                    final calificado = await CalificarBottomSheet.mostrar(
                                      context,
                                      nombre: p.nombreComprador ?? 'el comprador',
                                      onEnviar: (estrellas) => PedidoService.calificarComprador(p.codigo, estrellas),
                                    );
                                    if (calificado == true) _cargar();
                                  },
                                  icon: const Icon(Icons.star_outline_rounded, size: 18),
                                  label: const Text('Calificar al comprador'),
                                  style: OutlinedButton.styleFrom(
                                    foregroundColor: PKColors.alerta,
                                    side: const BorderSide(color: PKColors.amarilloDorado),
                                    minimumSize: const Size(140, 48),
                                  ),
                                ),
                              ],
                            ],
                          ],
                        ),
                      ),
                    );
                    },
                  ),
            ),
          ),
        ],
      ),
    );
  }
}
