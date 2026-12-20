import 'dart:typed_data';
import 'package:flutter/material.dart';
import 'package:image_picker/image_picker.dart';
import '../constants/api_constants.dart';
import '../theme/theme.dart';

// ══════════════════════════════════════════════════════════════════════════════
// COMPONENTES REUTILIZABLES DE PUNTOKAMPUS
// Todos usan solo tokens de app/lib/theme/. Prohibido colores sueltos.
// ══════════════════════════════════════════════════════════════════════════════

// ─── Botón Primario ───────────────────────────────────────────────────────────
/// Botón principal: fondo primario, texto blanco, radio 12, alto mínimo 48.
class PKBotonPrimario extends StatelessWidget {
  final String texto;
  final VoidCallback? onPressed;
  final bool cargando;
  final IconData? icono;

  const PKBotonPrimario({
    super.key,
    required this.texto,
    required this.onPressed,
    this.cargando = false,
    this.icono,
  });

  @override
  Widget build(BuildContext context) {
    if (cargando) {
      return ElevatedButton(
        onPressed: null,
        child: const SizedBox(
          height: 20,
          width: 20,
          child: CircularProgressIndicator(
            color: PKColors.sobrePrimario,
            strokeWidth: 2.5,
          ),
        ),
      );
    }

    if (icono == null) {
      return ElevatedButton(
        onPressed: onPressed,
        child: Text(texto, maxLines: 1, overflow: TextOverflow.ellipsis),
      );
    }

    return ElevatedButton.icon(
      onPressed: onPressed,
      icon: Icon(icono, size: 20, color: PKColors.sobrePrimario),
      label: Text(texto, maxLines: 1, overflow: TextOverflow.ellipsis),
    );
  }
}

// ─── Botón Secundario ─────────────────────────────────────────────────────────
/// Botón secundario: fondo tarjeta, borde borde, texto titulo.
class PKBotonSecundario extends StatelessWidget {
  final String texto;
  final VoidCallback? onPressed;
  final IconData? icono;

  const PKBotonSecundario({
    super.key,
    required this.texto,
    required this.onPressed,
    this.icono,
  });

  @override
  Widget build(BuildContext context) {
    if (icono == null) {
      return OutlinedButton(
        onPressed: onPressed,
        child: Text(texto, maxLines: 1, overflow: TextOverflow.ellipsis),
      );
    }

    return OutlinedButton.icon(
      onPressed: onPressed,
      icon: Icon(icono, size: 20),
      label: Text(texto, maxLines: 1, overflow: TextOverflow.ellipsis),
    );
  }
}

// ─── Tarjeta base ─────────────────────────────────────────────────────────────
/// Tarjeta con fondo tarjeta, borde, radio 16 y sombra suave.
class PKTarjeta extends StatelessWidget {
  final Widget child;
  final EdgeInsetsGeometry? padding;
  final VoidCallback? onTap;

  const PKTarjeta({
    super.key,
    required this.child,
    this.padding,
    this.onTap,
  });

  @override
  Widget build(BuildContext context) {
    final content = Container(
      padding: padding ?? const EdgeInsets.all(PKSpacing.base),
      decoration: BoxDecoration(
        color: PKColors.tarjeta,
        borderRadius: PKRadii.tarjetaAll,
        border: Border.all(color: const Color(0x99E5E0D6)),
        boxShadow: PKShadows.tarjeta,
      ),
      child: Material(
        color: Colors.transparent,
        child: child,
      ),
    );

    if (onTap != null) {
      return GestureDetector(onTap: onTap, child: content);
    }
    return content;
  }
}

// ─── Campo con etiqueta ───────────────────────────────────────────────────────
/// Campo de texto con etiqueta visible encima, estilo PuntoKampus.
class PKCampoEtiquetado extends StatelessWidget {
  final String etiqueta;
  final String? hint;
  final TextEditingController? controller;
  final TextInputType? keyboardType;
  final String? Function(String?)? validator;
  final bool obscureText;
  final int maxLines;
  final int? maxLength;
  final Widget? prefixIcon;
  final Widget? suffixIcon;
  final bool autofocus;
  final bool readOnly;
  final VoidCallback? onTap;
  final void Function(String)? onChanged;
  final TextStyle? style;
  final Iterable<String>? autofillHints;
  final TextInputAction? textInputAction;

  const PKCampoEtiquetado({
    super.key,
    required this.etiqueta,
    this.hint,
    this.controller,
    this.keyboardType,
    this.validator,
    this.obscureText = false,
    this.maxLines = 1,
    this.maxLength,
    this.prefixIcon,
    this.suffixIcon,
    this.autofocus = false,
    this.readOnly = false,
    this.onTap,
    this.onChanged,
    this.style,
    this.autofillHints,
    this.textInputAction,
  });

  @override
  Widget build(BuildContext context) {
    return Column(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        Text(etiqueta, style: PKTextStyles.etiqueta),
        const SizedBox(height: PKSpacing.xs),
        TextFormField(
          controller: controller,
          keyboardType: keyboardType,
          obscureText: obscureText,
          maxLines: maxLines,
          maxLength: maxLength,
          autofocus: autofocus,
          readOnly: readOnly,
          onTap: onTap,
          onChanged: onChanged,
          style: style ?? PKTextStyles.cuerpo,
          validator: validator,
          autofillHints: autofillHints,
          textInputAction: textInputAction,
          decoration: InputDecoration(
            hintText: hint,
            prefixIcon: prefixIcon,
            suffixIcon: suffixIcon,
            counterText: maxLength != null ? null : '',
          ),
        ),
      ],
    );
  }
}

// ─── Mascota Nutria PuntoKampus (7 expresiones) ──────────────────────────────
enum MascotaEstado {
  corriendo,
  saludo,
  curiosa,
  sorprendida,
  triste,
  seria,
  dormida,
}

class PKMascota extends StatelessWidget {
  final MascotaEstado estado;
  final double size;
  final BoxFit fit;

  const PKMascota({
    super.key,
    required this.estado,
    this.size = 110,
    this.fit = BoxFit.contain,
  });

  String get _assetPath => switch (estado) {
        MascotaEstado.corriendo => 'assets/images/nutria_corriendo.png',
        MascotaEstado.saludo => 'assets/images/nutria_saludo.png',
        MascotaEstado.curiosa => 'assets/images/nutria_curiosa.png',
        MascotaEstado.sorprendida => 'assets/images/nutria_sorprendida.png',
        MascotaEstado.triste => 'assets/images/nutria_triste.png',
        MascotaEstado.seria => 'assets/images/nutria_seria.png',
        MascotaEstado.dormida => 'assets/images/nutria_dormida.png',
      };

  @override
  Widget build(BuildContext context) {
    return Image.asset(
      _assetPath,
      width: size,
      height: size,
      fit: fit,
      errorBuilder: (_, __, ___) => Container(
        width: size * 0.72,
        height: size * 0.72,
        decoration: const BoxDecoration(
          color: PKColors.verdePastel,
          shape: BoxShape.circle,
        ),
        child: Icon(
          Icons.pets_rounded,
          size: size * 0.36,
          color: PKColors.primario,
        ),
      ),
    );
  }
}

// ─── Indicador de carga animado con la nutria corriendo ───────────────────────
class PKCargandoMascota extends StatefulWidget {
  final String? mensaje;
  final double mascotaSize;

  const PKCargandoMascota({
    super.key,
    this.mensaje,
    this.mascotaSize = 86,
  });

  @override
  State<PKCargandoMascota> createState() => _PKCargandoMascotaState();
}

class _PKCargandoMascotaState extends State<PKCargandoMascota>
    with SingleTickerProviderStateMixin {
  late final AnimationController _controller;

  @override
  void initState() {
    super.initState();
    _controller = AnimationController(
      vsync: this,
      duration: const Duration(milliseconds: 900),
    )..repeat();
  }

  @override
  void dispose() {
    _controller.dispose();
    super.dispose();
  }

  @override
  Widget build(BuildContext context) {
    return Center(
      child: Column(
        mainAxisSize: MainAxisSize.min,
        children: [
          AnimatedBuilder(
            animation: _controller,
            builder: (_, __) {
              final step = (_controller.value * 3).floor();
              return Row(
                mainAxisSize: MainAxisSize.min,
                crossAxisAlignment: CrossAxisAlignment.center,
                children: [
                  Row(
                    mainAxisSize: MainAxisSize.min,
                    children: List.generate(3, (i) {
                      final active = i == step;
                      return AnimatedContainer(
                        duration: const Duration(milliseconds: 220),
                        margin: const EdgeInsets.symmetric(horizontal: 5),
                        width: active ? 9 : 7,
                        height: active ? 9 : 7,
                        decoration: BoxDecoration(
                          color: active ? PKColors.primario : PKColors.verdeNatural.withOpacity(0.45),
                          shape: BoxShape.circle,
                        ),
                      );
                    }),
                  ),
                  const SizedBox(width: 14),
                  Transform.translate(
                    offset: Offset(0, -3 * (0.5 - (_controller.value - 0.5).abs())),
                    child: PKMascota(
                      estado: MascotaEstado.corriendo,
                      size: widget.mascotaSize,
                    ),
                  ),
                ],
              );
            },
          ),
          if (widget.mensaje != null && widget.mensaje!.isNotEmpty) ...[
            const SizedBox(height: PKSpacing.sm),
            Text(
              widget.mensaje!,
              style: PKTextStyles.cuerpoSecundario,
              textAlign: TextAlign.center,
            ),
          ],
        ],
      ),
    );
  }
}

// ─── Pantalla de Carga / Splash (Pantalla inicial limpia con nutria) ──────────
class PKSplashScreen extends StatefulWidget {
  final Widget nextScreen;
  final Duration duration;

  const PKSplashScreen({
    super.key,
    required this.nextScreen,
    this.duration = const Duration(milliseconds: 1700),
  });

  @override
  State<PKSplashScreen> createState() => _PKSplashScreenState();
}

class _PKSplashScreenState extends State<PKSplashScreen> {
  @override
  void initState() {
    super.initState();
    Future.delayed(widget.duration, () {
      if (!mounted) return;
      Navigator.of(context).pushReplacement(
        PageRouteBuilder(
          transitionDuration: const Duration(milliseconds: 350),
          pageBuilder: (_, __, ___) => widget.nextScreen,
          transitionsBuilder: (_, animation, __, child) => FadeTransition(
            opacity: animation,
            child: child,
          ),
        ),
      );
    });
  }

  @override
  Widget build(BuildContext context) {
    return const Scaffold(
      backgroundColor: PKColors.tarjeta,
      body: SafeArea(
        child: Center(
          child: PKCargandoMascota(mascotaSize: 108),
        ),
      ),
    );
  }
}

// ─── Insignia "Matriculado" (plan gratis) ─────────────────────────────────────
class PKInsigniaMatriculado extends StatelessWidget {
  const PKInsigniaMatriculado({super.key});

  @override
  Widget build(BuildContext context) {
    return Container(
      padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 4),
      decoration: BoxDecoration(
        color: PKColors.tarjeta,
        borderRadius: PKRadii.chipAll,
        border: Border.all(color: PKColors.borde),
      ),
      child: Row(
        mainAxisSize: MainAxisSize.min,
        children: [
          const Icon(Icons.school_outlined, size: 13, color: PKColors.secundario),
          const SizedBox(width: 4),
          Text('Matriculado', style: PKTextStyles.etiqueta.copyWith(color: PKColors.secundario)),
        ],
      ),
    );
  }
}

// ─── Insignia "Sacó 10" (Premium) ────────────────────────────────────────────
class PKInsigniaSaco10 extends StatelessWidget {
  const PKInsigniaSaco10({super.key});

  @override
  Widget build(BuildContext context) {
    return Container(
      padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 4),
      decoration: BoxDecoration(
        color: PKColors.duraznoPastel,
        borderRadius: PKRadii.chipAll,
        border: Border.all(color: PKColors.amarilloDorado.withOpacity(0.55)),
      ),
      child: Row(
        mainAxisSize: MainAxisSize.min,
        children: [
          const Icon(Icons.star_rounded, size: 13, color: PKColors.alerta),
          const SizedBox(width: 4),
          Text(
            'Sacó 10',
            style: PKTextStyles.etiqueta.copyWith(
              color: PKColors.avisoTextoOscuro,
              fontWeight: FontWeight.w700,
            ),
          ),
        ],
      ),
    );
  }
}

// ─── Pastilla de estado de pedido ─────────────────────────────────────────────
enum EstadoPedido { pendiente, entregado, cancelado, vencido }

class PKPastillaEstado extends StatelessWidget {
  final EstadoPedido estado;
  final String? textoPersonalizado;

  const PKPastillaEstado({super.key, required this.estado, this.textoPersonalizado});

  @override
  Widget build(BuildContext context) {
    final config = _config();
    return Container(
      padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 4),
      decoration: BoxDecoration(
        color: config.$1,
        borderRadius: PKRadii.chipAll,
      ),
      child: Text(
        textoPersonalizado ?? config.$3,
        style: PKTextStyles.etiqueta.copyWith(
          color: config.$2,
          fontWeight: FontWeight.w600,
        ),
      ),
    );
  }

  (Color, Color, String) _config() => switch (estado) {
    EstadoPedido.pendiente  => (PKColors.avisoFondo,  PKColors.avisoTexto,  'Pendiente'),
    EstadoPedido.entregado  => (PKColors.okFondo,     PKColors.okTexto,     'Entregado'),
    EstadoPedido.cancelado  => (PKColors.neutroFondo, PKColors.secundario,  'Cancelado'),
    EstadoPedido.vencido    => (PKColors.errorFondo,  PKColors.error,       'Vencido'),
  };
}

/// Convierte string de BD a EstadoPedido
EstadoPedido estadoFromString(String? s) => switch (s?.toLowerCase()) {
  'entregado' || 'completado' => EstadoPedido.entregado,
  'cancelado'                  => EstadoPedido.cancelado,
  'vencido'                    => EstadoPedido.vencido,
  _                            => EstadoPedido.pendiente,
};

// ─── Estado vacío ─────────────────────────────────────────────────────────────
class PKEstadoVacio extends StatelessWidget {
  final IconData icono;
  final String titulo;
  final String? subtitulo;
  final String? botonTexto;
  final VoidCallback? onBoton;
  final MascotaEstado mascota;

  const PKEstadoVacio({
    super.key,
    required this.icono,
    required this.titulo,
    this.subtitulo,
    this.botonTexto,
    this.onBoton,
    this.mascota = MascotaEstado.curiosa,
  });

  @override
  Widget build(BuildContext context) {
    return Center(
      child: Padding(
        padding: const EdgeInsets.symmetric(horizontal: PKSpacing.xl, vertical: PKSpacing.xxl),
        child: Column(
          mainAxisAlignment: MainAxisAlignment.center,
          children: [
            PKMascota(estado: mascota, size: 112),
            const SizedBox(height: PKSpacing.base),
            Text(titulo, textAlign: TextAlign.center, style: PKTextStyles.tituloSeccion),
            if (subtitulo != null) ...[
              const SizedBox(height: PKSpacing.sm),
              Text(subtitulo!, textAlign: TextAlign.center, style: PKTextStyles.cuerpoSecundario),
            ],
            if (botonTexto != null && onBoton != null) ...[
              const SizedBox(height: PKSpacing.lg),
              SizedBox(
                width: 210,
                child: PKBotonPrimario(texto: botonTexto!, onPressed: onBoton),
              ),
            ],
          ],
        ),
      ),
    );
  }
}

// ─── Estado de error ──────────────────────────────────────────────────────────
class PKEstadoError extends StatelessWidget {
  final String mensaje;
  final VoidCallback onReintentar;

  const PKEstadoError({super.key, required this.mensaje, required this.onReintentar});

  @override
  Widget build(BuildContext context) {
    return Center(
      child: Padding(
        padding: const EdgeInsets.all(PKSpacing.xl),
        child: Column(
          mainAxisAlignment: MainAxisAlignment.center,
          children: [
            const PKMascota(estado: MascotaEstado.triste, size: 112),
            const SizedBox(height: PKSpacing.base),
            Text(
              'Algo salió mal',
              style: PKTextStyles.tituloSeccion.copyWith(color: PKColors.error),
            ),
            const SizedBox(height: PKSpacing.sm),
            Text(mensaje, textAlign: TextAlign.center, style: PKTextStyles.cuerpoSecundario),
            const SizedBox(height: PKSpacing.lg),
            SizedBox(
              width: 200,
              child: PKBotonSecundario(texto: 'Reintentar', onPressed: onReintentar),
            ),
          ],
        ),
      ),
    );
  }
}

// ─── Esqueleto de carga ───────────────────────────────────────────────────────
class PKEsqueleto extends StatelessWidget {
  final double height;
  final double? width;
  final double borderRadius;

  const PKEsqueleto({
    super.key,
    this.height = 80,
    this.width,
    this.borderRadius = PKRadii.boton,
  });

  @override
  Widget build(BuildContext context) {
    return Container(
      height: height,
      width: width ?? double.infinity,
      margin: const EdgeInsets.only(bottom: PKSpacing.md),
      decoration: BoxDecoration(
        color: PKColors.neutroFondo,
        borderRadius: BorderRadius.circular(borderRadius),
      ),
    );
  }
}

// ─── Logo PuntoKampus ─────────────────────────────────────────────────────────
class PKLogo extends StatelessWidget {
  final double fontSize;
  final bool mostrarIcono;
  const PKLogo({super.key, this.fontSize = 20, this.mostrarIcono = true});

  @override
  Widget build(BuildContext context) {
    return Row(
      mainAxisSize: MainAxisSize.min,
      children: [
        if (mostrarIcono) ...[
          Image.asset(
            'assets/images/logo_pk.png',
            width: fontSize * 1.45,
            height: fontSize * 1.45,
            fit: BoxFit.contain,
            errorBuilder: (_, __, ___) => Container(
              width: fontSize * 1.35,
              height: fontSize * 1.35,
              decoration: const BoxDecoration(
                color: PKColors.primario,
                shape: BoxShape.circle,
              ),
              child: Icon(Icons.pets_rounded, size: fontSize * 0.8, color: PKColors.sobrePrimario),
            ),
          ),
          const SizedBox(width: 8),
        ],
        RichText(
          text: TextSpan(
            style: PKTextStyles.logoPunto.copyWith(fontSize: fontSize),
            children: [
              const TextSpan(text: 'Punto'),
              TextSpan(
                text: 'Kampus',
                style: PKTextStyles.logoKampus.copyWith(fontSize: fontSize),
              ),
            ],
          ),
        ),
      ],
    );
  }
}

// ─── Snackbar helpers ─────────────────────────────────────────────────────────
void pkSnackOk(BuildContext context, String mensaje) {
  ScaffoldMessenger.of(context)
    ..hideCurrentSnackBar()
    ..showSnackBar(
      SnackBar(
        behavior: SnackBarBehavior.floating,
        shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(14)),
        margin: const EdgeInsets.fromLTRB(16, 0, 16, 16),
        backgroundColor: PKColors.primario,
        content: Row(
          children: [
            const Icon(Icons.check_circle_rounded, color: PKColors.sobrePrimario, size: 20),
            const SizedBox(width: 10),
            Expanded(
              child: Text(
                mensaje,
                style: PKTextStyles.etiqueta.copyWith(
                  color: PKColors.sobrePrimario,
                  fontWeight: FontWeight.w700,
                  fontSize: 13,
                ),
              ),
            ),
          ],
        ),
      ),
    );
}

void pkSnackError(BuildContext context, String mensaje) {
  ScaffoldMessenger.of(context)
    ..hideCurrentSnackBar()
    ..showSnackBar(
      SnackBar(
        behavior: SnackBarBehavior.floating,
        shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(14)),
        margin: const EdgeInsets.fromLTRB(16, 0, 16, 16),
        backgroundColor: PKColors.errorFondo,
        content: Row(
          children: [
            const Icon(Icons.error_outline_rounded, color: PKColors.error, size: 20),
            const SizedBox(width: 10),
            Expanded(
              child: Text(
                mensaje,
                style: PKTextStyles.etiqueta.copyWith(
                  color: PKColors.error,
                  fontWeight: FontWeight.w600,
                  fontSize: 13,
                ),
              ),
            ),
          ],
        ),
      ),
    );
}

void pkSnackInfo(BuildContext context, String mensaje) {
  ScaffoldMessenger.of(context).showSnackBar(
    SnackBar(
      content: Text(mensaje, style: PKTextStyles.etiqueta.copyWith(color: PKColors.titulo)),
      backgroundColor: PKColors.tarjeta,
    ),
  );
}

// ─── Navegación adaptable ─────────────────────────────────────────────────────
/// Selector responsivo: NavigationBar en móvil, NavigationRail en tableta/escritorio.
class PKNavegacionAdaptable extends StatelessWidget {
  final int indiceActual;
  final ValueChanged<int> onSeleccion;
  final List<PKNavItem> items;
  final Widget body;

  const PKNavegacionAdaptable({
    super.key,
    required this.indiceActual,
    required this.onSeleccion,
    required this.items,
    required this.body,
  });

  @override
  Widget build(BuildContext context) {
    final ancho = MediaQuery.of(context).size.width;

    if (ancho >= PKBreakpoints.mobile) {
      // Tableta/escritorio: NavigationRail lateral
      return Scaffold(
        body: Row(
          children: [
            NavigationRail(
              selectedIndex: indiceActual,
              onDestinationSelected: onSeleccion,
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
              destinations: items
                  .map((i) => NavigationRailDestination(
                        icon: Icon(i.icono),
                        selectedIcon: Icon(i.iconoActivo ?? i.icono),
                        label: Text(i.etiqueta),
                      ))
                  .toList(),
            ),
            const VerticalDivider(width: 1, color: PKColors.borde),
            Expanded(child: body),
          ],
        ),
      );
    }

    // Móvil: NavigationBar inferior
    return Scaffold(
      body: body,
      bottomNavigationBar: Container(
        decoration: const BoxDecoration(
          border: Border(top: BorderSide(color: PKColors.borde)),
        ),
        child: NavigationBar(
          selectedIndex: indiceActual,
          onDestinationSelected: onSeleccion,
          destinations: items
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

class PKNavItem {
  final IconData icono;
  final IconData? iconoActivo;
  final String etiqueta;
  const PKNavItem({required this.icono, this.iconoActivo, required this.etiqueta});
}

// ─── Selector de Imagen (Galería) ─────────────────────────────────────────────
/// Permite elegir fotos de la galería para productos, logos y comprobantes.
class PKSelectorImagen extends StatefulWidget {
  final String etiqueta;
  final String? urlActual;
  final Uint8List? bytesIniciales;
  final String? nombreArchivoInicial;
  final void Function(Uint8List bytes, String nombreArchivo) onImagenSeleccionada;
  final VoidCallback? onRemover;
  final double altura;
  final bool circular;

  const PKSelectorImagen({
    super.key,
    required this.etiqueta,
    this.urlActual,
    this.bytesIniciales,
    this.nombreArchivoInicial,
    required this.onImagenSeleccionada,
    this.onRemover,
    this.altura = 160,
    this.circular = false,
  });

  @override
  State<PKSelectorImagen> createState() => _PKSelectorImagenState();
}

class _PKSelectorImagenState extends State<PKSelectorImagen> {
  Uint8List? _bytes;
  String? _nombreArchivo;
  bool _seleccionando = false;

  @override
  void initState() {
    super.initState();
    _bytes = widget.bytesIniciales;
    _nombreArchivo = widget.nombreArchivoInicial;
  }

  Future<void> _elegirDeGaleria() async {
    setState(() => _seleccionando = true);
    try {
      final picker = ImagePicker();
      final picked = await picker.pickImage(
        source: ImageSource.gallery,
        maxWidth: 1920,
        maxHeight: 1920,
        imageQuality: 85,
      );

      if (picked != null) {
        final bytes = await picked.readAsBytes();
        setState(() {
          _bytes = bytes;
          _nombreArchivo = picked.name;
        });
        widget.onImagenSeleccionada(bytes, picked.name);
      }
    } catch (e) {
      if (mounted) {
        pkSnackError(context, 'No se pudo abrir la galería. Revisa los permisos.');
      }
    } finally {
      if (mounted) setState(() => _seleccionando = false);
    }
  }

  @override
  Widget build(BuildContext context) {
    final tieneFoto = _bytes != null || (widget.urlActual != null && widget.urlActual!.isNotEmpty);

    return Column(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        Text(widget.etiqueta, style: PKTextStyles.etiqueta),
        const SizedBox(height: PKSpacing.xs),
        InkWell(
          onTap: _seleccionando ? null : _elegirDeGaleria,
          borderRadius: widget.circular ? BorderRadius.circular(100) : PKRadii.tarjetaAll,
          child: Container(
            height: widget.altura,
            width: widget.circular ? widget.altura : double.infinity,
            decoration: BoxDecoration(
              color: PKColors.tarjeta,
              shape: widget.circular ? BoxShape.circle : BoxShape.rectangle,
              borderRadius: widget.circular ? null : PKRadii.tarjetaAll,
              border: Border.all(
                color: tieneFoto ? PKColors.primario : PKColors.borde,
                width: tieneFoto ? 1.5 : 1,
              ),
            ),
            child: ClipRRect(
              borderRadius: widget.circular ? BorderRadius.circular(100) : PKRadii.tarjetaAll,
              child: _seleccionando
                  ? const Center(child: CircularProgressIndicator(color: PKColors.primario))
                  : _bytes != null
                      ? Stack(
                          fit: StackFit.expand,
                          children: [
                            Image.memory(_bytes!, fit: BoxFit.cover),
                            Positioned(
                              bottom: PKSpacing.xs,
                              right: PKSpacing.xs,
                              child: Container(
                                padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 4),
                                decoration: BoxDecoration(
                                  color: Colors.black.withOpacity(0.65),
                                  borderRadius: PKRadii.botonAll,
                                ),
                                child: Row(
                                  mainAxisSize: MainAxisSize.min,
                                  children: [
                                    const Icon(Icons.photo_library_outlined, size: 14, color: PKColors.sobrePrimario),
                                    const SizedBox(width: 4),
                                    Text('Cambiar', style: PKTextStyles.etiqueta.copyWith(color: PKColors.sobrePrimario, fontSize: 11)),
                                  ],
                                ),
                              ),
                            ),
                          ],
                        )
                      : (widget.urlActual != null && widget.urlActual!.isNotEmpty)
                          ? Image.network(
                              ApiConstants.formatearUrlImagen(widget.urlActual) ?? widget.urlActual!,
                              fit: BoxFit.cover,
                              errorBuilder: (_, __, ___) => const Center(
                                child: Icon(Icons.broken_image_outlined, color: PKColors.secundario),
                              ),
                            )
                          : Center(
                              child: SingleChildScrollView(
                                physics: const NeverScrollableScrollPhysics(),
                                child: Padding(
                                  padding: const EdgeInsets.all(PKSpacing.xs),
                                  child: Column(
                                    mainAxisAlignment: MainAxisAlignment.center,
                                    mainAxisSize: MainAxisSize.min,
                                    children: [
                                      Icon(
                                        Icons.add_photo_alternate_outlined,
                                        size: widget.circular ? 28 : 38,
                                        color: PKColors.primario,
                                      ),
                                      const SizedBox(height: 2),
                                      Text(
                                        widget.circular ? 'Subir foto' : 'Elegir de la galería',
                                        textAlign: TextAlign.center,
                                        style: PKTextStyles.etiqueta.copyWith(
                                          color: PKColors.primario,
                                          fontWeight: FontWeight.w700,
                                          fontSize: widget.circular ? 11 : 13,
                                        ),
                                      ),
                                      if (!widget.circular) ...[
                                        const SizedBox(height: 2),
                                        Text(
                                          'PNG o JPG hasta 5MB',
                                          style: PKTextStyles.etiqueta.copyWith(fontSize: 11),
                                        ),
                                      ],
                                    ],
                                  ),
                                ),
                              ),
                            ),
            ),
          ),
        ),
      ],
    );
  }
}


// ─── PKWheelTimePicker ─────────────────────────────────────────────────────────
/// Selector de hora mediante ruedas verticales (Wheel Time Picker).
/// Reemplaza showTimePicker (reloj circular) en toda la app.
///
/// Uso:
/// ```dart
/// final TimeOfDay? resultado = await PKWheelTimePicker.mostrar(
///   context, initialTime: TimeOfDay(hour: 8, minute: 0));
/// ```
class PKWheelTimePicker extends StatefulWidget {
  final TimeOfDay initialTime;
  const PKWheelTimePicker({super.key, required this.initialTime});

  static Future<TimeOfDay?> mostrar(BuildContext context, {required TimeOfDay initialTime}) {
    return showModalBottomSheet<TimeOfDay>(
      context: context,
      backgroundColor: PKColors.tarjeta,
      isScrollControlled: true,
      shape: const RoundedRectangleBorder(
        borderRadius: BorderRadius.vertical(top: Radius.circular(20)),
      ),
      builder: (_) => PKWheelTimePicker(initialTime: initialTime),
    );
  }

  @override
  State<PKWheelTimePicker> createState() => _PKWheelTimePickerState();
}

class _PKWheelTimePickerState extends State<PKWheelTimePicker> {
  late int _hora;
  late int _minuto;
  late FixedExtentScrollController _ctrlHora;
  late FixedExtentScrollController _ctrlMinuto;

  @override
  void initState() {
    super.initState();
    _hora = widget.initialTime.hour;
    _minuto = widget.initialTime.minute;
    _ctrlHora = FixedExtentScrollController(initialItem: _hora);
    _ctrlMinuto = FixedExtentScrollController(initialItem: _minuto);
  }

  @override
  void dispose() {
    _ctrlHora.dispose();
    _ctrlMinuto.dispose();
    super.dispose();
  }

  @override
  Widget build(BuildContext context) {
    return SafeArea(
      child: Padding(
        padding: const EdgeInsets.fromLTRB(PKSpacing.base, PKSpacing.lg, PKSpacing.base, PKSpacing.lg),
        child: Column(
          mainAxisSize: MainAxisSize.min,
          children: [
            // Handle bar
            Container(
              width: 40,
              height: 4,
              margin: const EdgeInsets.only(bottom: PKSpacing.md),
              decoration: BoxDecoration(
                color: PKColors.borde,
                borderRadius: BorderRadius.circular(2),
              ),
            ),
            Text('Selecciona la hora', style: PKTextStyles.tituloSeccion),
            const SizedBox(height: PKSpacing.base),

            // Ruedas
            SizedBox(
              height: 180,
              child: Row(
                mainAxisAlignment: MainAxisAlignment.center,
                children: [
                  // Rueda de horas (00–23)
                  _buildRueda(
                    controller: _ctrlHora,
                    itemCount: 24,
                    label: (i) => i.toString().padLeft(2, '0'),
                    onChanged: (i) => setState(() => _hora = i),
                  ),
                  // Separador ":"
                  Padding(
                    padding: const EdgeInsets.symmetric(horizontal: PKSpacing.md),
                    child: Text(
                      ':',
                      style: PKTextStyles.tituloPantalla.copyWith(
                        fontSize: 28,
                        color: PKColors.primario,
                      ),
                    ),
                  ),
                  // Rueda de minutos (00–59)
                  _buildRueda(
                    controller: _ctrlMinuto,
                    itemCount: 60,
                    label: (i) => i.toString().padLeft(2, '0'),
                    onChanged: (i) => setState(() => _minuto = i),
                  ),
                ],
              ),
            ),

            const SizedBox(height: PKSpacing.base),

            // Vista previa
            Container(
              padding: const EdgeInsets.symmetric(horizontal: PKSpacing.lg, vertical: PKSpacing.sm),
              decoration: BoxDecoration(
                color: PKColors.primarioSuave,
                borderRadius: PKRadii.botonAll,
              ),
              child: Text(
                '${_hora.toString().padLeft(2, '0')}:${_minuto.toString().padLeft(2, '0')}',
                style: PKTextStyles.tituloPantalla.copyWith(
                  fontSize: 32,
                  letterSpacing: 4,
                  color: PKColors.primario,
                ),
              ),
            ),

            const SizedBox(height: PKSpacing.base),

            Row(
              children: [
                Expanded(
                  child: OutlinedButton(
                    onPressed: () => Navigator.pop(context),
                    child: const Text('Cancelar'),
                  ),
                ),
                const SizedBox(width: PKSpacing.md),
                Expanded(
                  child: PKBotonPrimario(
                    texto: 'Aceptar',
                    onPressed: () => Navigator.pop(context, TimeOfDay(hour: _hora, minute: _minuto)),
                  ),
                ),
              ],
            ),
          ],
        ),
      ),
    );
  }

  Widget _buildRueda({
    required FixedExtentScrollController controller,
    required int itemCount,
    required String Function(int) label,
    required ValueChanged<int> onChanged,
  }) {
    return SizedBox(
      width: 72,
      child: Stack(
        alignment: Alignment.center,
        children: [
          // Resaltador del ítem central
          Container(
            height: 48,
            decoration: BoxDecoration(
              color: PKColors.primarioSuave,
              borderRadius: BorderRadius.circular(10),
              border: Border.all(color: PKColors.primario, width: 1.5),
            ),
          ),
          ListWheelScrollView.useDelegate(
            controller: controller,
            itemExtent: 48,
            diameterRatio: 1.5,
            physics: const FixedExtentScrollPhysics(),
            perspective: 0.003,
            onSelectedItemChanged: onChanged,
            childDelegate: ListWheelChildBuilderDelegate(
              childCount: itemCount,
              builder: (context, index) {
                final esSeleccionado = controller.hasClients &&
                    controller.selectedItem == index;
                return Center(
                  child: Text(
                    label(index),
                    style: TextStyle(
                      fontSize: esSeleccionado ? 22 : 17,
                      fontWeight: esSeleccionado ? FontWeight.w800 : FontWeight.w400,
                      color: esSeleccionado ? PKColors.primario : PKColors.secundario,
                      fontFamily: 'DMSans',
                    ),
                  ),
                );
              },
            ),
          ),
        ],
      ),
    );
  }
}

/// Fila compacta de metadatos con ícono vectorial profesional y texto adaptable.
class PKInfoLinea extends StatelessWidget {
  final IconData icono;
  final String texto;
  final Color? iconColor;
  final TextStyle? style;
  final double iconSize;

  const PKInfoLinea({
    super.key,
    required this.icono,
    required this.texto,
    this.iconColor,
    this.style,
    this.iconSize = 14,
  });

  @override
  Widget build(BuildContext context) {
    final textStyle = style ?? PKTextStyles.etiqueta;
    return Row(
      crossAxisAlignment: CrossAxisAlignment.center,
      children: [
        Icon(
          icono,
          size: iconSize,
          color: iconColor ?? textStyle.color ?? PKColors.secundario,
        ),
        const SizedBox(width: 5),
        Expanded(
          child: Text(
            texto,
            style: textStyle,
          ),
        ),
      ],
    );
  }
}
