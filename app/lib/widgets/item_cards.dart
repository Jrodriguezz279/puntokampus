import 'package:flutter/material.dart';
import 'package:provider/provider.dart';
import '../theme/theme.dart';
import '../models/tienda.dart';
import '../models/producto.dart';
import '../providers/favoritos_provider.dart';
import 'pk_components.dart';

class StoreCard extends StatelessWidget {
  final Tienda tienda;
  final VoidCallback onTap;

  const StoreCard({
    super.key,
    required this.tienda,
    required this.onTap,
  });

  @override
  Widget build(BuildContext context) {
    return Container(
      margin: const EdgeInsets.only(bottom: PKSpacing.md),
      decoration: BoxDecoration(
        color: PKColors.tarjeta,
        borderRadius: PKRadii.tarjetaAll,
        border: Border.all(color: PKColors.borde),
        boxShadow: PKShadows.tarjeta,
      ),
      child: Material(
        color: Colors.transparent,
        child: InkWell(
          onTap: onTap,
          borderRadius: PKRadii.tarjetaAll,
          child: Padding(
            padding: const EdgeInsets.all(PKSpacing.base),
            child: Row(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                // Avatar con Logo o Inicial
                Container(
                  width: 60,
                  height: 60,
                  decoration: BoxDecoration(
                    color: PKColors.primarioSuave,
                    borderRadius: PKRadii.imagenAll,
                    border: Border.all(color: PKColors.borde),
                  ),
                  clipBehavior: Clip.antiAlias,
                  child: (tienda.logoUrl != null && tienda.logoUrl!.isNotEmpty)
                      ? Image.network(
                          tienda.logoUrl!,
                          fit: BoxFit.cover,
                          errorBuilder: (_, __, ___) => _buildInitial(),
                        )
                      : _buildInitial(),
                ),
                const SizedBox(width: PKSpacing.md),

                // Información
                Expanded(
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      Row(
                        children: [
                          Expanded(
                            child: Text(
                              tienda.nombre,
                              style: PKTextStyles.tituloTarjeta,
                              maxLines: 1,
                              overflow: TextOverflow.ellipsis,
                            ),
                          ),
                          _buildRatingBadge(tienda),
                          const SizedBox(width: PKSpacing.xs),
                          if (tienda.esPremium)
                            const PKInsigniaSaco10()
                          else
                            const PKInsigniaMatriculado(),
                          const SizedBox(width: PKSpacing.xs),
                          FavTiendaButton(tiendaId: tienda.id),
                        ],
                      ),
                      if (tienda.descripcion != null && tienda.descripcion!.isNotEmpty) ...[
                        const SizedBox(height: PKSpacing.xs),
                        Text(
                          tienda.descripcion!,
                          style: PKTextStyles.cuerpoSecundario.copyWith(fontSize: 13),
                          maxLines: 2,
                          overflow: TextOverflow.ellipsis,
                        ),
                      ],
                      const SizedBox(height: PKSpacing.sm),
                      Row(
                        children: [
                          if (tienda.puntoEntrega != null) ...[
                            const Icon(Icons.location_on_outlined, size: 14, color: PKColors.secundario),
                            const SizedBox(width: 2),
                            Flexible(
                              child: Text(
                                tienda.puntoEntrega!.nombre,
                                style: PKTextStyles.etiqueta,
                                maxLines: 1,
                                overflow: TextOverflow.ellipsis,
                              ),
                            ),
                            const SizedBox(width: PKSpacing.sm),
                          ],
                          if (tienda.categoria1 != null) ...[
                            const Icon(Icons.label_outline, size: 14, color: PKColors.secundario),
                            const SizedBox(width: 2),
                            Text(
                              tienda.categoria1!.nombre,
                              style: PKTextStyles.etiqueta,
                            ),
                          ],
                          // Tramo 2: badge "Pausada"
                          if (!tienda.puedeRecibirPedidos) ...[
                            const SizedBox(width: PKSpacing.sm),
                            Container(
                              padding: const EdgeInsets.symmetric(horizontal: 7, vertical: 3),
                              decoration: BoxDecoration(
                                color: PKColors.avisoFondo,
                                borderRadius: BorderRadius.circular(8),
                              ),
                              child: const Row(
                                mainAxisSize: MainAxisSize.min,
                                children: [
                                  Icon(Icons.pause_rounded, size: 12, color: PKColors.avisoTextoOscuro),
                                  SizedBox(width: 3),
                                  Text(
                                    'Pausada',
                                    style: TextStyle(
                                      fontSize: 11,
                                      fontWeight: FontWeight.w600,
                                      color: PKColors.avisoTextoOscuro,
                                      fontFamily: 'DMSans',
                                    ),
                                  ),
                                ],
                              ),
                            ),
                          ],
                          // Badge "Abierto" en verde si la tienda está abierta
                          if (tienda.puedeRecibirPedidos && tienda.estaAbierto) ...[
                            const SizedBox(width: PKSpacing.sm),
                            Container(
                              padding: const EdgeInsets.symmetric(horizontal: 7, vertical: 2),
                              decoration: BoxDecoration(
                                color: PKColors.verdePastel,
                                border: Border.all(color: PKColors.verdeNatural.withOpacity(0.35)),
                                borderRadius: BorderRadius.circular(6),
                              ),
                              child: const Row(
                                mainAxisSize: MainAxisSize.min,
                                children: [
                                  Icon(Icons.circle, size: 7, color: PKColors.verdeSecundario),
                                  SizedBox(width: 4),
                                  Text(
                                    'Abierto',
                                    style: TextStyle(
                                      fontSize: 11,
                                      fontWeight: FontWeight.w700,
                                      color: PKColors.primario,
                                      fontFamily: 'DMSans',
                                    ),
                                  ),
                                ],
                              ),
                            ),
                          ],
                          // Badge "Cerrado" cuando está fuera de horario
                          if (tienda.puedeRecibirPedidos && !tienda.estaAbierto) ...[
                            const SizedBox(width: PKSpacing.sm),
                            Container(
                              padding: const EdgeInsets.symmetric(horizontal: 7, vertical: 2),
                              decoration: BoxDecoration(
                                color: PKColors.errorFondo,
                                border: Border.all(color: PKColors.notificacion.withOpacity(0.3)),
                                borderRadius: BorderRadius.circular(6),
                              ),
                              child: const Row(
                                mainAxisSize: MainAxisSize.min,
                                children: [
                                  Icon(Icons.circle, size: 7, color: PKColors.notificacion),
                                  SizedBox(width: 4),
                                  Text(
                                    'Cerrado',
                                    style: TextStyle(
                                      fontSize: 11,
                                      fontWeight: FontWeight.w700,
                                      color: PKColors.notificacion,
                                      fontFamily: 'DMSans',
                                    ),
                                  ),
                                ],
                              ),
                            ),
                          ],
                        ],
                      ),
                    ],
                  ),
                ),
              ],
            ),
          ),
        ),
      ),
    );
  }

  Widget _buildRatingBadge(Tienda t) {
    if (t.estrellasPromedio != null && t.estrellasTotal > 0) {
      return Container(
        margin: const EdgeInsets.only(right: 6),
        padding: const EdgeInsets.symmetric(horizontal: 6, vertical: 2),
        decoration: BoxDecoration(
          color: PKColors.duraznoPastel,
          borderRadius: BorderRadius.circular(6),
          border: Border.all(color: PKColors.amarilloDorado.withOpacity(0.5)),
        ),
        child: Row(
          mainAxisSize: MainAxisSize.min,
          children: [
            const Icon(Icons.star_rounded, size: 14, color: PKColors.amarilloDorado),
            const SizedBox(width: 2),
            Text(
              t.estrellasPromedio!.toStringAsFixed(1),
              style: const TextStyle(
                fontSize: 12,
                fontWeight: FontWeight.w800,
                color: PKColors.titulo,
                fontFamily: 'DMSans',
              ),
            ),
            const SizedBox(width: 2),
            Text(
              '(${t.estrellasTotal})',
              style: const TextStyle(
                fontSize: 10,
                fontWeight: FontWeight.w600,
                color: PKColors.secundario,
                fontFamily: 'DMSans',
              ),
            ),
          ],
        ),
      );
    }
    return const Padding(
      padding: EdgeInsets.only(right: 6),
      child: Row(
        mainAxisSize: MainAxisSize.min,
        children: [
          Icon(Icons.auto_awesome_rounded, size: 12, color: PKColors.secundario),
          SizedBox(width: 3),
          Text(
            'Nueva',
            style: TextStyle(
              fontSize: 11,
              fontWeight: FontWeight.w600,
              color: PKColors.secundario,
              fontStyle: FontStyle.italic,
              fontFamily: 'DMSans',
            ),
          ),
        ],
      ),
    );
  }

  Widget _buildInitial() {
    return Center(
      child: Text(
        tienda.nombre.isNotEmpty ? tienda.nombre[0].toUpperCase() : 'T',
        style: const TextStyle(
          fontSize: 22,
          fontWeight: FontWeight.bold,
          color: PKColors.primario,
          fontFamily: 'DMSans',
        ),
      ),
    );
  }
}

class ProductCard extends StatelessWidget {
  final Producto producto;
  final VoidCallback onTap;
  final VoidCallback onAddToCart;

  const ProductCard({
    super.key,
    required this.producto,
    required this.onTap,
    required this.onAddToCart,
  });

  @override
  Widget build(BuildContext context) {
    return Container(
      margin: const EdgeInsets.only(bottom: PKSpacing.md),
      decoration: BoxDecoration(
        color: PKColors.tarjeta,
        borderRadius: PKRadii.tarjetaAll,
        border: Border.all(color: PKColors.borde),
        boxShadow: PKShadows.tarjeta,
      ),
      child: Material(
        color: Colors.transparent,
        child: InkWell(
          onTap: onTap,
          borderRadius: PKRadii.tarjetaAll,
          child: Padding(
            padding: const EdgeInsets.all(PKSpacing.md),
            child: Row(
              crossAxisAlignment: CrossAxisAlignment.center,
              children: [
                // Foto de producto (radio 12)
                Container(
                  width: 72,
                  height: 72,
                  decoration: BoxDecoration(
                    color: PKColors.neutroFondo,
                    borderRadius: PKRadii.imagenAll,
                    border: Border.all(color: PKColors.borde),
                  ),
                  clipBehavior: Clip.antiAlias,
                  child: (producto.primeraFotoUrl != null && producto.primeraFotoUrl!.isNotEmpty)
                      ? Image.network(
                          producto.primeraFotoUrl!,
                          fit: BoxFit.cover,
                          errorBuilder: (_, __, ___) => const Icon(Icons.fastfood_outlined, color: PKColors.secundario),
                        )
                      : const Icon(Icons.fastfood_outlined, color: PKColors.secundario),
                ),
                const SizedBox(width: PKSpacing.md),

                // Detalle
                Expanded(
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      Text(
                        producto.nombre,
                        style: PKTextStyles.tituloTarjeta.copyWith(fontSize: 15),
                        maxLines: 1,
                        overflow: TextOverflow.ellipsis,
                      ),
                      if (producto.descripcion != null && producto.descripcion!.isNotEmpty) ...[
                        const SizedBox(height: 2),
                        Text(
                          producto.descripcion!,
                          style: PKTextStyles.cuerpoSecundario.copyWith(fontSize: 12),
                          maxLines: 2,
                          overflow: TextOverflow.ellipsis,
                        ),
                      ],
                      const SizedBox(height: PKSpacing.xs),
                      // Tramo 2: precio con descuento
                      if (producto.tieneDescuento) ...[
                        Row(
                          children: [
                            Text(
                              '\$${producto.precioEfectivo.toStringAsFixed(2)}',
                              style: PKTextStyles.precio,
                            ),
                            const SizedBox(width: PKSpacing.sm),
                            Text(
                              '\$${producto.precio.toStringAsFixed(2)}',
                              style: PKTextStyles.etiqueta.copyWith(
                                decoration: TextDecoration.lineThrough,
                                color: PKColors.secundario,
                              ),
                            ),
                            const SizedBox(width: 4),
                            Container(
                              padding: const EdgeInsets.symmetric(horizontal: 5, vertical: 1),
                              decoration: BoxDecoration(
                                color: PKColors.alerta,
                                borderRadius: BorderRadius.circular(4),
                              ),
                              child: Text(
                                '-${producto.porcentajeDescuento.toStringAsFixed(0)}%',
                                style: const TextStyle(
                                  fontSize: 10,
                                  fontWeight: FontWeight.bold,
                                  color: PKColors.sobrePrimario,
                                  fontFamily: 'DMSans',
                                ),
                              ),
                            ),
                          ],
                        ),
                      ] else ...[
                        Text(
                          '\$${producto.precio.toStringAsFixed(2)}',
                          style: PKTextStyles.precio,
                        ),
                      ],
                    ],
                  ),
                ),

                // Botón añadir o pastilla Agotado
                Row(
                  mainAxisSize: MainAxisSize.min,
                  children: [
                    FavProductoButton(productoId: producto.id),
                    if (producto.disponible)
                      IconButton(
                        onPressed: onAddToCart,
                        icon: const Icon(Icons.add_shopping_cart, color: PKColors.primario),
                        tooltip: 'Agregar al carrito',
                      )
                    else
                      Container(
                        padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 4),
                        decoration: BoxDecoration(
                          color: PKColors.neutroFondo,
                          borderRadius: PKRadii.chipAll,
                        ),
                        child: Text(
                          'Agotado',
                          style: PKTextStyles.etiqueta.copyWith(
                            color: PKColors.secundario,
                            fontWeight: FontWeight.bold,
                          ),
                        ),
                      ),
                  ],
                ),
              ],
            ),
          ),
        ),
      ),
    );
  }
}

// ─── Botones reutilizables de Favorito ───────────────────────────────────────
class FavTiendaButton extends StatelessWidget {
  final int tiendaId;
  final double size;
  const FavTiendaButton({super.key, required this.tiendaId, this.size = 20});

  @override
  Widget build(BuildContext context) {
    final favs = Provider.of<FavoritosProvider>(context);
    final isFav = favs.esTiendaFav(tiendaId);
    return Tooltip(
      message: isFav ? 'Quitar de favoritos' : 'Agregar a favoritos',
      child: InkWell(
        onTap: () async {
          final agregado = !isFav;
          await favs.toggleTienda(tiendaId);
          if (context.mounted && agregado) {
            pkSnackOk(context, 'Tienda guardada en Favoritos');
          }
        },
        borderRadius: BorderRadius.circular(20),
        child: Padding(
          padding: const EdgeInsets.all(4),
          child: AnimatedSwitcher(
            duration: const Duration(milliseconds: 200),
            child: Icon(
              isFav ? Icons.favorite_rounded : Icons.favorite_border_rounded,
              key: ValueKey(isFav),
              size: size,
              color: isFav ? PKColors.alerta : PKColors.iconoInactivo,
            ),
          ),
        ),
      ),
    );
  }
}

class FavProductoButton extends StatelessWidget {
  final int productoId;
  final double size;
  const FavProductoButton({super.key, required this.productoId, this.size = 20});

  @override
  Widget build(BuildContext context) {
    final favs = Provider.of<FavoritosProvider>(context);
    final isFav = favs.esProductoFav(productoId);
    return Tooltip(
      message: isFav ? 'Quitar de favoritos' : 'Agregar a favoritos',
      child: InkWell(
        onTap: () async {
          final agregado = !isFav;
          await favs.toggleProducto(productoId);
          if (context.mounted && agregado) {
            pkSnackOk(context, 'Producto guardado en Favoritos');
          }
        },
        borderRadius: BorderRadius.circular(20),
        child: Padding(
          padding: const EdgeInsets.all(4),
          child: AnimatedSwitcher(
            duration: const Duration(milliseconds: 200),
            child: Icon(
              isFav ? Icons.favorite_rounded : Icons.favorite_border_rounded,
              key: ValueKey(isFav),
              size: size,
              color: isFav ? PKColors.alerta : PKColors.iconoInactivo,
            ),
          ),
        ),
      ),
    );
  }
}

// ─── Tarjeta de Producto en Cuadrícula (Vitrina) ─────────────────────────────
class ProductGridCard extends StatelessWidget {
  final Producto producto;
  final VoidCallback onTap;

  const ProductGridCard({
    super.key,
    required this.producto,
    required this.onTap,
  });

  @override
  Widget build(BuildContext context) {
    return Container(
      decoration: BoxDecoration(
        color: PKColors.tarjeta,
        borderRadius: BorderRadius.circular(16),
        border: Border.all(color: PKColors.borde),
        boxShadow: PKShadows.tarjeta,
      ),
      clipBehavior: Clip.antiAlias,
      child: Material(
        color: Colors.transparent,
        child: InkWell(
          onTap: onTap,
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              // Foto del producto con badge de descuento
              Stack(
                children: [
                  Container(
                    height: 110,
                    width: double.infinity,
                    color: PKColors.neutroFondo,
                    child: (producto.primeraFotoUrl != null && producto.primeraFotoUrl!.isNotEmpty)
                        ? Image.network(
                            producto.primeraFotoUrl!,
                            fit: BoxFit.cover,
                            errorBuilder: (_, __, ___) => const Center(
                              child: Icon(Icons.fastfood_outlined, color: PKColors.secundario, size: 28),
                            ),
                          )
                        : const Center(
                            child: Icon(Icons.fastfood_outlined, color: PKColors.secundario, size: 28),
                          ),
                  ),
                  if (producto.tieneDescuento)
                    Positioned(
                      top: 6,
                      right: 6,
                      child: Container(
                        padding: const EdgeInsets.symmetric(horizontal: 6, vertical: 2),
                        decoration: BoxDecoration(
                          color: PKColors.alerta,
                          borderRadius: BorderRadius.circular(5),
                          boxShadow: [
                            BoxShadow(
                              color: PKColors.verdeOscuro.withOpacity(0.18),
                              blurRadius: 4,
                              offset: const Offset(0, 1),
                            ),
                          ],
                        ),
                        child: Text(
                          '-${producto.porcentajeDescuento.toStringAsFixed(0)}% OFF',
                          style: const TextStyle(
                            fontSize: 10,
                            fontWeight: FontWeight.w800,
                            color: Colors.white,
                            fontFamily: 'DMSans',
                          ),
                        ),
                      ),
                    ),
                  Positioned(
                    top: 6,
                    left: 6,
                    child: Row(
                      mainAxisSize: MainAxisSize.min,
                      children: [
                        FavProductoButton(productoId: producto.id, size: 16),
                        if (!producto.disponible) ...[
                          const SizedBox(width: 4),
                          Container(
                            padding: const EdgeInsets.symmetric(horizontal: 6, vertical: 2),
                            decoration: BoxDecoration(
                              color: PKColors.verdeOscuro.withOpacity(0.85),
                              borderRadius: BorderRadius.circular(5),
                            ),
                            child: const Text(
                              'Agotado',
                              style: TextStyle(
                                fontSize: 9,
                                fontWeight: FontWeight.bold,
                                color: Colors.white,
                                fontFamily: 'DMSans',
                              ),
                            ),
                          ),
                        ],
                      ],
                    ),
                  ),
                ],
              ),

              // Información del producto
              Expanded(
                child: Padding(
                  padding: const EdgeInsets.all(10),
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    mainAxisAlignment: MainAxisAlignment.spaceBetween,
                    children: [
                      Column(
                        crossAxisAlignment: CrossAxisAlignment.start,
                        children: [
                          if (producto.tiendaNombre != null && producto.tiendaNombre!.isNotEmpty)
                            Row(
                              children: [
                                const Icon(Icons.storefront_outlined, size: 11, color: PKColors.secundario),
                                const SizedBox(width: 3),
                                Expanded(
                                  child: Text(
                                    '${producto.tiendaNombre}',
                                    style: const TextStyle(
                                      fontSize: 10,
                                      color: PKColors.secundario,
                                      fontWeight: FontWeight.w500,
                                      fontFamily: 'DMSans',
                                    ),
                                    maxLines: 1,
                                    overflow: TextOverflow.ellipsis,
                                  ),
                                ),
                              ],
                            ),
                          const SizedBox(height: 2),
                          Text(
                            producto.nombre,
                            style: const TextStyle(
                              fontSize: 13,
                              fontWeight: FontWeight.bold,
                              color: PKColors.titulo,
                              fontFamily: 'DMSans',
                              height: 1.2,
                            ),
                            maxLines: 2,
                            overflow: TextOverflow.ellipsis,
                          ),
                        ],
                      ),
                      Row(
                        crossAxisAlignment: CrossAxisAlignment.end,
                        children: [
                          Expanded(
                            child: Column(
                              crossAxisAlignment: CrossAxisAlignment.start,
                              children: [
                                if (producto.tieneDescuento)
                                  Text(
                                    '\$${producto.precio.toStringAsFixed(2)}',
                                    style: const TextStyle(
                                      fontSize: 10,
                                      decoration: TextDecoration.lineThrough,
                                      color: PKColors.secundario,
                                      fontFamily: 'DMSans',
                                    ),
                                  ),
                                Text(
                                  '\$${producto.precioEfectivo.toStringAsFixed(2)}',
                                  style: const TextStyle(
                                    fontSize: 14,
                                    fontWeight: FontWeight.w800,
                                    color: PKColors.primario,
                                    fontFamily: 'DMSans',
                                  ),
                                ),
                              ],
                            ),
                          ),
                          Container(
                            padding: const EdgeInsets.all(5),
                            decoration: const BoxDecoration(
                              color: PKColors.primarioSuave,
                              shape: BoxShape.circle,
                            ),
                            child: const Icon(
                              Icons.arrow_forward_rounded,
                              size: 13,
                              color: PKColors.primario,
                            ),
                          ),
                        ],
                      ),
                    ],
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

/// Tarjeta compacta de tienda en cuadrícula 2 columnas (diseño mockup Stitch)
class StoreGridCard extends StatelessWidget {
  final Tienda tienda;
  final VoidCallback onTap;

  const StoreGridCard({
    super.key,
    required this.tienda,
    required this.onTap,
  });

  @override
  Widget build(BuildContext context) {
    final fotoUrl = (tienda.portadaUrl != null && tienda.portadaUrl!.isNotEmpty)
        ? tienda.portadaUrl
        : tienda.logoUrl;

    return Container(
      decoration: BoxDecoration(
        color: PKColors.tarjeta,
        borderRadius: PKRadii.tarjetaAll,
        border: Border.all(color: PKColors.borde),
        boxShadow: PKShadows.tarjeta,
      ),
      clipBehavior: Clip.antiAlias,
      child: Material(
        color: Colors.transparent,
        child: InkWell(
          onTap: onTap,
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              // Foto superior + corazon flotante + estado
              Stack(
                children: [
                  Container(
                    height: 102,
                    width: double.infinity,
                    decoration: const BoxDecoration(
                      gradient: LinearGradient(
                        colors: [PKColors.verdePastel, Color(0xFFDFEAD4)],
                        begin: Alignment.topLeft,
                        end: Alignment.bottomRight,
                      ),
                    ),
                    child: (fotoUrl != null && fotoUrl.isNotEmpty)
                        ? Image.network(
                            fotoUrl,
                            fit: BoxFit.cover,
                            errorBuilder: (_, __, ___) => _initialAvatar(),
                          )
                        : _initialAvatar(),
                  ),
                  Positioned(
                    top: 7,
                    right: 7,
                    child: Container(
                      decoration: BoxDecoration(
                        color: Colors.white.withOpacity(0.94),
                        shape: BoxShape.circle,
                        boxShadow: const [BoxShadow(color: Color(0x18000000), blurRadius: 6, offset: Offset(0, 2))],
                      ),
                      child: FavTiendaButton(tiendaId: tienda.id, size: 17),
                    ),
                  ),
                  Positioned(
                    top: 7,
                    left: 7,
                    child: Container(
                      padding: const EdgeInsets.symmetric(horizontal: 7, vertical: 2),
                      decoration: BoxDecoration(
                        color: tienda.puedeRecibirPedidos
                            ? (tienda.estaAbierto ? PKColors.verdePastel : Colors.white.withOpacity(0.92))
                            : PKColors.avisoFondo,
                        borderRadius: BorderRadius.circular(999),
                      ),
                      child: Text(
                        !tienda.puedeRecibirPedidos
                            ? 'Pausada'
                            : (tienda.estaAbierto ? 'Abierto' : 'Cerrado'),
                        style: TextStyle(
                          fontSize: 10,
                          fontWeight: FontWeight.w700,
                          color: !tienda.puedeRecibirPedidos
                              ? PKColors.avisoTextoOscuro
                              : (tienda.estaAbierto ? PKColors.primario : PKColors.secundario),
                          fontFamily: 'DMSans',
                        ),
                      ),
                    ),
                  ),
                ],
              ),
              Expanded(
                child: Padding(
                  padding: const EdgeInsets.fromLTRB(10, 8, 10, 10),
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    mainAxisAlignment: MainAxisAlignment.spaceBetween,
                    children: [
                      Column(
                        crossAxisAlignment: CrossAxisAlignment.start,
                        children: [
                          Text(
                            tienda.nombre,
                            style: const TextStyle(
                              fontSize: 14,
                              fontWeight: FontWeight.w800,
                              color: PKColors.titulo,
                              fontFamily: 'DMSans',
                            ),
                            maxLines: 1,
                            overflow: TextOverflow.ellipsis,
                          ),
                          const SizedBox(height: 3),
                          Row(
                            children: [
                              Icon(
                                (tienda.estrellasPromedio != null && tienda.estrellasTotal > 0)
                                    ? Icons.star_rounded
                                    : Icons.auto_awesome_rounded,
                                size: 14,
                                color: (tienda.estrellasPromedio != null && tienda.estrellasTotal > 0)
                                    ? PKColors.amarilloDorado
                                    : PKColors.secundario,
                              ),
                              const SizedBox(width: 3),
                              Expanded(
                                child: Text(
                                  (tienda.estrellasPromedio != null && tienda.estrellasTotal > 0)
                                      ? '${tienda.estrellasPromedio!.toStringAsFixed(1)} (${tienda.estrellasTotal})'
                                      : (tienda.categoria1?.nombre ?? 'Nueva'),
                                  style: const TextStyle(
                                    fontSize: 11,
                                    fontWeight: FontWeight.w600,
                                    color: PKColors.secundario,
                                    fontFamily: 'DMSans',
                                  ),
                                  maxLines: 1,
                                  overflow: TextOverflow.ellipsis,
                                ),
                              ),
                            ],
                          ),
                        ],
                      ),
                      SizedBox(
                        width: double.infinity,
                        height: 32,
                        child: ElevatedButton(
                          onPressed: onTap,
                          style: ElevatedButton.styleFrom(
                            backgroundColor: PKColors.primario,
                            foregroundColor: PKColors.sobrePrimario,
                            elevation: 0,
                            padding: EdgeInsets.zero,
                            shape: const StadiumBorder(),
                          ),
                          child: const Text(
                            'Entrar',
                            style: TextStyle(fontSize: 12, fontWeight: FontWeight.w700, fontFamily: 'DMSans'),
                          ),
                        ),
                      ),
                    ],
                  ),
                ),
              ),
            ],
          ),
        ),
      ),
    );
  }

  Widget _initialAvatar() {
    return Center(
      child: Container(
        width: 48,
        height: 48,
        decoration: BoxDecoration(
          color: PKColors.tarjeta,
          borderRadius: BorderRadius.circular(16),
          boxShadow: PKShadows.tarjeta,
        ),
        child: Center(
          child: Text(
            tienda.nombre.isNotEmpty ? tienda.nombre[0].toUpperCase() : 'T',
            style: const TextStyle(
              fontSize: 20,
              fontWeight: FontWeight.w800,
              color: PKColors.primario,
              fontFamily: 'DMSans',
            ),
          ),
        ),
      ),
    );
  }
}

/// Tarjeta de producto en cuadrícula dentro de TiendaScreen con botón pill "Agregar"
class ProductCatalogGridCard extends StatelessWidget {
  final Producto producto;
  final VoidCallback onTap;
  final VoidCallback onAddToCart;

  const ProductCatalogGridCard({
    super.key,
    required this.producto,
    required this.onTap,
    required this.onAddToCart,
  });

  @override
  Widget build(BuildContext context) {
    return Container(
      decoration: BoxDecoration(
        color: PKColors.tarjeta,
        borderRadius: PKRadii.tarjetaAll,
        border: Border.all(color: PKColors.borde),
        boxShadow: PKShadows.tarjeta,
      ),
      clipBehavior: Clip.antiAlias,
      child: Material(
        color: Colors.transparent,
        child: InkWell(
          onTap: onTap,
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              Stack(
                children: [
                  Container(
                    height: 108,
                    width: double.infinity,
                    color: PKColors.neutroFondo,
                    child: (producto.primeraFotoUrl != null && producto.primeraFotoUrl!.isNotEmpty)
                        ? Image.network(
                            producto.primeraFotoUrl!,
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
                    top: 7,
                    right: 7,
                    child: Container(
                      decoration: BoxDecoration(
                        color: Colors.white.withOpacity(0.94),
                        shape: BoxShape.circle,
                        boxShadow: const [BoxShadow(color: Color(0x18000000), blurRadius: 6, offset: Offset(0, 2))],
                      ),
                      child: FavProductoButton(productoId: producto.id, size: 17),
                    ),
                  ),
                  if (producto.tieneDescuento)
                    Positioned(
                      top: 7,
                      left: 7,
                      child: Container(
                        padding: const EdgeInsets.symmetric(horizontal: 6, vertical: 2),
                        decoration: BoxDecoration(
                          color: PKColors.alerta,
                          borderRadius: BorderRadius.circular(6),
                        ),
                        child: Text(
                          '-${producto.porcentajeDescuento.toStringAsFixed(0)}%',
                          style: const TextStyle(fontSize: 10, fontWeight: FontWeight.w800, color: Colors.white, fontFamily: 'DMSans'),
                        ),
                      ),
                    ),
                ],
              ),
              Expanded(
                child: Padding(
                  padding: const EdgeInsets.fromLTRB(10, 8, 10, 10),
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    mainAxisAlignment: MainAxisAlignment.spaceBetween,
                    children: [
                      Column(
                        crossAxisAlignment: CrossAxisAlignment.start,
                        children: [
                          Text(
                            producto.nombre,
                            style: const TextStyle(
                              fontSize: 13,
                              fontWeight: FontWeight.w700,
                              color: PKColors.titulo,
                              fontFamily: 'DMSans',
                              height: 1.2,
                            ),
                            maxLines: 2,
                            overflow: TextOverflow.ellipsis,
                          ),
                          const SizedBox(height: 3),
                          Row(
                            children: [
                              Text(
                                '\$${producto.precioEfectivo.toStringAsFixed(2)}',
                                style: const TextStyle(
                                  fontSize: 14,
                                  fontWeight: FontWeight.w800,
                                  color: PKColors.primario,
                                  fontFamily: 'DMSans',
                                ),
                              ),
                              if (producto.tieneDescuento) ...[
                                const SizedBox(width: 4),
                                Text(
                                  '\$${producto.precio.toStringAsFixed(2)}',
                                  style: const TextStyle(
                                    fontSize: 10,
                                    decoration: TextDecoration.lineThrough,
                                    color: PKColors.secundario,
                                    fontFamily: 'DMSans',
                                  ),
                                ),
                              ],
                            ],
                          ),
                        ],
                      ),
                      SizedBox(
                        width: double.infinity,
                        height: 32,
                        child: producto.disponible
                            ? ElevatedButton(
                                onPressed: onAddToCart,
                                style: ElevatedButton.styleFrom(
                                  backgroundColor: PKColors.primario,
                                  foregroundColor: PKColors.sobrePrimario,
                                  elevation: 0,
                                  padding: EdgeInsets.zero,
                                  shape: const StadiumBorder(),
                                ),
                                child: const Text(
                                  'Agregar',
                                  style: TextStyle(fontSize: 12, fontWeight: FontWeight.w700, fontFamily: 'DMSans'),
                                ),
                              )
                            : Container(
                                alignment: Alignment.center,
                                decoration: BoxDecoration(
                                  color: PKColors.neutroFondo,
                                  borderRadius: BorderRadius.circular(999),
                                ),
                                child: const Text(
                                  'Agotado',
                                  style: TextStyle(fontSize: 11, fontWeight: FontWeight.w700, color: PKColors.secundario, fontFamily: 'DMSans'),
                                ),
                              ),
                      ),
                    ],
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
