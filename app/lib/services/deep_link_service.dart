import 'dart:async';
import 'package:app_links/app_links.dart';
import 'package:flutter/foundation.dart';

class QrConfirmacionLink {
  final String codigoPedido;
  final String codigoEntrega;

  const QrConfirmacionLink({
    required this.codigoPedido,
    required this.codigoEntrega,
  });

  String get llaveUnica => '$codigoPedido:$codigoEntrega';
}

/// Escucha enlaces entrantes (Android App Links y esquema puntokampus://)
/// para confirmar entregas de pedidos directamente dentro de la app móvil.
class DeepLinkService {
  DeepLinkService._();

  static final AppLinks _appLinks = AppLinks();

  /// Extrae código de pedido y código de entrega desde:
  /// - https://puntokampus-app.onrender.com/app/pedidos/{codigo}/confirmar?c={pin}
  /// - puntokampus://confirmar-entrega?codigo={codigo}&c={pin}
  /// - puntokampus://pedidos/{codigo}/confirmar?c={pin}
  static QrConfirmacionLink? parseConfirmacionUri(Uri uri) {
    final cParam = (uri.queryParameters['c'] ?? uri.queryParameters['codigo_entrega'] ?? '').trim();

    if (uri.scheme == 'puntokampus') {
      final codigoQuery = (uri.queryParameters['codigo'] ?? '').trim();
      if (codigoQuery.isNotEmpty && cParam.isNotEmpty) {
        return QrConfirmacionLink(codigoPedido: codigoQuery, codigoEntrega: cParam);
      }
    }

    final segs = uri.pathSegments.where((s) => s.isNotEmpty).toList();
    final idxPedidos = segs.indexOf('pedidos');
    if (idxPedidos != -1 &&
        segs.length >= idxPedidos + 3 &&
        segs[idxPedidos + 2] == 'confirmar' &&
        cParam.isNotEmpty) {
      return QrConfirmacionLink(
        codigoPedido: segs[idxPedidos + 1],
        codigoEntrega: cParam,
      );
    }

    return null;
  }

  static Future<QrConfirmacionLink?> obtenerEnlaceInicial() async {
    try {
      final uri = await _appLinks.getInitialLink();
      if (uri == null) return null;
      return parseConfirmacionUri(uri);
    } catch (e) {
      debugPrint('DeepLinkService.obtenerEnlaceInicial omitido: $e');
      return null;
    }
  }

  static StreamSubscription<Uri>? escucharEnlaces(
    void Function(QrConfirmacionLink link) onConfirmacionQr,
  ) {
    try {
      return _appLinks.uriLinkStream.listen(
        (uri) {
          final parsed = parseConfirmacionUri(uri);
          if (parsed != null) {
            onConfirmacionQr(parsed);
          }
        },
        onError: (e) {
          debugPrint('DeepLinkService stream error: $e');
        },
      );
    } catch (e) {
      debugPrint('DeepLinkService.escucharEnlaces omitido: $e');
      return null;
    }
  }
}
