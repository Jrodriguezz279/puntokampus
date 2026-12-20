import 'package:flutter/material.dart';
import '../theme/pk_colors.dart';

/// Ilustraciones vectoriales multicapa y duotono diseñadas a medida para las categorías de PuntoKampus.
class PKCategoryArt extends StatelessWidget {
  final String nombre;
  final double size;

  const PKCategoryArt({
    super.key,
    required this.nombre,
    this.size = 38,
  });

  String _resolverTipo(String raw) {
    final lower = raw.toLowerCase().trim();
    if (lower.isEmpty || lower == 'todas') return 'todas';
    if (lower.contains('postre') || lower.contains('dulce') || lower.contains('pastel')) return 'postres';
    if (lower.contains('comida') || lower.contains('snack') || lower.contains('almuerz')) return 'comida';
    if (lower.contains('bebida') || lower.contains('caf') || lower.contains('jugo')) return 'bebidas';
    if (lower.contains('ropa') || lower.contains('accesor') || lower.contains('moda')) return 'ropa';
    if (lower.contains('tecnolog') || lower.contains('compu') || lower.contains('electr')) return 'tecnologia';
    if (lower.contains('papel') || lower.contains('impres') || lower.contains('util') || lower.contains('útiles')) return 'papeleria';
    if (lower.contains('serv') || lower.contains('tutor') || lower.contains('clase')) return 'servicios';
    return 'otros';
  }

  @override
  Widget build(BuildContext context) {
    return CustomPaint(
      size: Size.square(size),
      painter: _CategoryArtPainter(_resolverTipo(nombre)),
    );
  }
}

class _CategoryArtPainter extends CustomPainter {
  final String tipo;
  _CategoryArtPainter(this.tipo);

  @override
  void paint(Canvas canvas, Size size) {
    final s = size.width / 64.0;
    canvas.save();
    canvas.scale(s, s);

    switch (tipo) {
      case 'todas':
        _drawTodas(canvas);
        break;
      case 'comida':
        _drawComida(canvas);
        break;
      case 'postres':
        _drawPostres(canvas);
        break;
      case 'bebidas':
        _drawBebidas(canvas);
        break;
      case 'ropa':
        _drawRopa(canvas);
        break;
      case 'tecnologia':
        _drawTecnologia(canvas);
        break;
      case 'papeleria':
        _drawPapeleria(canvas);
        break;
      case 'servicios':
        _drawServicios(canvas);
        break;
      default:
        _drawOtros(canvas);
    }

    canvas.restore();
  }

  void _drawTodas(Canvas canvas) {
    final greenDark = Paint()..color = PKColors.primario;
    final sage = Paint()..color = PKColors.verdeNatural.withOpacity(0.7);
    final amber = Paint()..color = PKColors.amarilloDorado;
    final cream = Paint()..color = const Color(0xFFFFF7DF);
    final peach = Paint()..color = PKColors.alerta;
    final peachSoft = Paint()..color = PKColors.duraznoPastel;
    final greenMid = Paint()..color = PKColors.verdeSecundario;

    canvas.drawRRect(RRect.fromRectAndRadius(const Rect.fromLTWH(8, 8, 22, 22), const Radius.circular(7)), greenDark);
    canvas.drawRRect(RRect.fromRectAndRadius(const Rect.fromLTWH(11, 11, 10, 4), const Radius.circular(2)), sage);

    canvas.drawRRect(RRect.fromRectAndRadius(const Rect.fromLTWH(34, 8, 22, 22), const Radius.circular(7)), amber);
    canvas.drawCircle(const Offset(45, 19), 5, cream);

    canvas.drawRRect(RRect.fromRectAndRadius(const Rect.fromLTWH(8, 34, 22, 22), const Radius.circular(7)), peach);
    canvas.drawCircle(const Offset(19, 45), 4.5, peachSoft);

    canvas.drawRRect(RRect.fromRectAndRadius(const Rect.fromLTWH(34, 34, 22, 22), const Radius.circular(7)), greenMid);
    final check = Paint()
      ..color = Colors.white
      ..style = PaintingStyle.stroke
      ..strokeWidth = 3
      ..strokeCap = StrokeCap.round
      ..strokeJoin = StrokeJoin.round;
    canvas.drawPath(Path()..moveTo(40, 45)..lineTo(43.5, 48.5)..lineTo(50, 42), check);
  }

  void _drawComida(Canvas canvas) {
    canvas.drawCircle(const Offset(32, 34), 22, Paint()..color = Colors.white);
    canvas.drawCircle(
      const Offset(32, 34),
      22,
      Paint()
        ..color = PKColors.primario
        ..style = PaintingStyle.stroke
        ..strokeWidth = 2.2,
    );
    canvas.drawCircle(const Offset(32, 34), 15.5, Paint()..color = PKColors.verdePastel);
    canvas.drawCircle(
      const Offset(32, 34),
      15.5,
      Paint()
        ..color = PKColors.verdeNatural
        ..style = PaintingStyle.stroke
        ..strokeWidth = 1.4,
    );

    // Tenedor izquierdo
    final forkPaint = Paint()..color = PKColors.primario;
    canvas.drawRRect(RRect.fromRectAndRadius(const Rect.fromLTWH(24.5, 29, 2.8, 20), const Radius.circular(1.4)), forkPaint);
    canvas.drawRRect(RRect.fromRectAndRadius(const Rect.fromLTWH(21, 24, 9.8, 6.5), const Radius.circular(3.2)), forkPaint);
    canvas.drawRect(const Rect.fromLTWH(21, 15, 2.1, 11), forkPaint);
    canvas.drawRect(const Rect.fromLTWH(24.9, 15, 2.1, 11), forkPaint);
    canvas.drawRect(const Rect.fromLTWH(28.7, 15, 2.1, 11), forkPaint);

    // Cuchillo derecho
    final knifePath = Path()
      ..moveTo(38, 15)
      ..quadraticBezierTo(44.5, 17.5, 44.5, 30.5)
      ..quadraticBezierTo(44.5, 34.5, 41, 35)
      ..lineTo(41, 48.5)
      ..arcToPoint(const Offset(38, 48.5), radius: const Radius.circular(1.5))
      ..close();
    canvas.drawPath(knifePath, Paint()..color = PKColors.verdeSecundario);
    canvas.drawLine(
      const Offset(40.2, 19),
      const Offset(42, 29.5),
      Paint()
        ..color = PKColors.verdePastel
        ..strokeWidth = 1.5
        ..strokeCap = StrokeCap.round,
    );
  }

  void _drawPostres(Canvas canvas) {
    // Capacillo
    final cup = Path()
      ..moveTo(18, 33)
      ..lineTo(46, 33)
      ..lineTo(42, 53)
      ..quadraticBezierTo(41.5, 56.4, 37.8, 56.4)
      ..lineTo(26.2, 56.4)
      ..quadraticBezierTo(22.5, 56.4, 22, 53)
      ..close();
    canvas.drawPath(cup, Paint()..color = PKColors.primario);

    final rib = Paint()
      ..color = PKColors.verdeNatural
      ..strokeWidth = 2
      ..strokeCap = StrokeCap.round;
    canvas.drawLine(const Offset(24, 35.5), const Offset(25.5, 53.5), rib);
    canvas.drawLine(const Offset(32, 35.5), const Offset(32, 53.5), rib);
    canvas.drawLine(const Offset(40, 35.5), const Offset(38.5, 53.5), rib);

    // Frosting
    final frosting = Path()
      ..moveTo(15, 33)
      ..quadraticBezierTo(13, 25, 22.5, 23)
      ..quadraticBezierTo(25, 14, 32, 15.5)
      ..quadraticBezierTo(39, 14, 41.5, 23)
      ..quadraticBezierTo(51, 25, 49, 33)
      ..quadraticBezierTo(46.5, 37.5, 39.5, 36.2)
      ..quadraticBezierTo(32, 38.5, 24.5, 36.2)
      ..quadraticBezierTo(17.5, 37.5, 15, 33)
      ..close();
    canvas.drawPath(frosting, Paint()..color = const Color(0xFFF6B89E));
    canvas.drawPath(
      frosting,
      Paint()
        ..color = PKColors.primario
        ..style = PaintingStyle.stroke
        ..strokeWidth = 2
        ..strokeJoin = StrokeJoin.round,
    );
    canvas.drawPath(
      Path()..moveTo(22, 28)..quadraticBezierTo(26, 24.5, 31, 26),
      Paint()
        ..color = Colors.white.withOpacity(0.85)
        ..style = PaintingStyle.stroke
        ..strokeWidth = 2.2
        ..strokeCap = StrokeCap.round,
    );

    // Cereza
    canvas.drawPath(
      Path()..moveTo(33, 13)..quadraticBezierTo(35.5, 8.5, 41, 8.5),
      Paint()
        ..color = PKColors.primario
        ..style = PaintingStyle.stroke
        ..strokeWidth = 2
        ..strokeCap = StrokeCap.round,
    );
    canvas.drawCircle(const Offset(32, 14), 5, Paint()..color = PKColors.notificacion);
    canvas.drawCircle(
      const Offset(32, 14),
      5,
      Paint()
        ..color = PKColors.primario
        ..style = PaintingStyle.stroke
        ..strokeWidth = 1.8,
    );
    canvas.drawCircle(const Offset(30.5, 12.5), 1.3, Paint()..color = Colors.white);
  }

  void _drawBebidas(Canvas canvas) {
    // Popote / sorbete
    canvas.drawLine(
      const Offset(36, 6),
      const Offset(31, 21),
      Paint()
        ..color = PKColors.primario
        ..strokeWidth = 4
        ..strokeCap = StrokeCap.round,
    );
    canvas.drawLine(
      const Offset(36, 6),
      const Offset(31, 21),
      Paint()
        ..color = PKColors.amarilloBrillante
        ..strokeWidth = 2
        ..strokeCap = StrokeCap.round,
    );

    // Domo
    final dome = Path()
      ..moveTo(18, 24)
      ..arcToPoint(const Offset(46, 24), radius: const Radius.circular(14))
      ..close();
    canvas.drawPath(dome, Paint()..color = PKColors.verdePastel);
    canvas.drawPath(
      dome,
      Paint()
        ..color = PKColors.primario
        ..style = PaintingStyle.stroke
        ..strokeWidth = 2.2,
    );

    // Cuerpo del vaso
    final body = Path()
      ..moveTo(19, 24)
      ..lineTo(45, 24)
      ..lineTo(41.5, 53)
      ..quadraticBezierTo(41.1, 56.8, 37.1, 56.8)
      ..lineTo(26.9, 56.8)
      ..quadraticBezierTo(22.9, 56.8, 22.5, 53)
      ..close();
    canvas.drawPath(body, Paint()..color = Colors.white);

    final fill = Path()
      ..moveTo(21.2, 33)
      ..lineTo(42.8, 33)
      ..lineTo(40.5, 52)
      ..quadraticBezierTo(40.2, 54.6, 37.5, 54.6)
      ..lineTo(26.5, 54.6)
      ..quadraticBezierTo(23.8, 54.6, 23.5, 52)
      ..close();
    canvas.drawPath(fill, Paint()..color = PKColors.amarilloDorado.withOpacity(0.88));

    canvas.drawPath(
      body,
      Paint()
        ..color = PKColors.primario
        ..style = PaintingStyle.stroke
        ..strokeWidth = 2.2,
    );

    // Perlas
    final pearl = Paint()..color = PKColors.verdeOscuro;
    canvas.drawCircle(const Offset(27, 48), 2.5, pearl);
    canvas.drawCircle(const Offset(34, 50), 2.5, pearl);
    canvas.drawCircle(const Offset(37, 43), 2.5, pearl);

    // Tapa
    canvas.drawRRect(
      RRect.fromRectAndRadius(const Rect.fromLTWH(16, 22, 32, 4.5), const Radius.circular(2.2)),
      Paint()..color = PKColors.verdeSecundario,
    );
  }

  void _drawRopa(Canvas canvas) {
    final shirt = Path()
      ..moveTo(22, 12)
      ..lineTo(11, 18)
      ..lineTo(6, 29)
      ..lineTo(15, 34)
      ..lineTo(19, 28)
      ..lineTo(19, 52)
      ..lineTo(45, 52)
      ..lineTo(45, 28)
      ..lineTo(49, 34)
      ..lineTo(58, 29)
      ..lineTo(53, 18)
      ..lineTo(42, 12)
      ..quadraticBezierTo(32, 18, 22, 12)
      ..close();
    canvas.drawPath(shirt, Paint()..color = PKColors.verdeSecundario);
    canvas.drawPath(
      shirt,
      Paint()
        ..color = PKColors.primario
        ..style = PaintingStyle.stroke
        ..strokeWidth = 2.2
        ..strokeJoin = StrokeJoin.round,
    );
    canvas.drawRRect(
      RRect.fromRectAndRadius(const Rect.fromLTWH(24, 34, 16, 10), const Radius.circular(3)),
      Paint()..color = PKColors.verdePastel,
    );
    canvas.drawCircle(const Offset(38, 24), 3, Paint()..color = PKColors.amarilloBrillante);
  }

  void _drawTecnologia(Canvas canvas) {
    canvas.drawRRect(
      RRect.fromRectAndRadius(const Rect.fromLTWH(12, 13, 40, 27), const Radius.circular(4)),
      Paint()..color = PKColors.primario,
    );
    canvas.drawRRect(
      RRect.fromRectAndRadius(const Rect.fromLTWH(15.5, 16.5, 33, 20), const Radius.circular(2)),
      Paint()..color = PKColors.azulPastel,
    );
    canvas.drawPath(
      Path()..moveTo(19, 31)..lineTo(26, 24)..lineTo(32, 28)..lineTo(42, 20),
      Paint()
        ..color = PKColors.verdeSecundario
        ..style = PaintingStyle.stroke
        ..strokeWidth = 2.6
        ..strokeCap = StrokeCap.round
        ..strokeJoin = StrokeJoin.round,
    );
    canvas.drawCircle(const Offset(42, 20), 2.5, Paint()..color = PKColors.amarilloDorado);
    final base = Path()
      ..moveTo(6, 42)
      ..lineTo(58, 42)
      ..lineTo(54.5, 49.5)
      ..quadraticBezierTo(53.8, 51.5, 51, 51.5)
      ..lineTo(13, 51.5)
      ..quadraticBezierTo(10.2, 51.5, 9.5, 49.5)
      ..close();
    canvas.drawPath(base, Paint()..color = PKColors.verdeSecundario);
    canvas.drawRRect(
      RRect.fromRectAndRadius(const Rect.fromLTWH(26, 45, 12, 2.5), const Radius.circular(1.2)),
      Paint()..color = PKColors.verdePastel,
    );
  }

  void _drawPapeleria(Canvas canvas) {
    canvas.drawRRect(
      RRect.fromRectAndRadius(const Rect.fromLTWH(18, 9, 28, 13), const Radius.circular(3)),
      Paint()..color = Colors.white,
    );
    canvas.drawRRect(
      RRect.fromRectAndRadius(const Rect.fromLTWH(18, 9, 28, 13), const Radius.circular(3)),
      Paint()
        ..color = PKColors.primario
        ..style = PaintingStyle.stroke
        ..strokeWidth = 2.2,
    );
    canvas.drawRRect(
      RRect.fromRectAndRadius(const Rect.fromLTWH(10, 20, 44, 22), const Radius.circular(6)),
      Paint()..color = PKColors.verdeSecundario,
    );
    canvas.drawRRect(
      RRect.fromRectAndRadius(const Rect.fromLTWH(10, 20, 44, 22), const Radius.circular(6)),
      Paint()
        ..color = PKColors.primario
        ..style = PaintingStyle.stroke
        ..strokeWidth = 2.2,
    );
    canvas.drawCircle(const Offset(46, 27), 2.5, Paint()..color = PKColors.amarilloBrillante);
    canvas.drawRRect(
      RRect.fromRectAndRadius(const Rect.fromLTWH(18, 34, 28, 20), const Radius.circular(3)),
      Paint()..color = Colors.white,
    );
    canvas.drawRRect(
      RRect.fromRectAndRadius(const Rect.fromLTWH(18, 34, 28, 20), const Radius.circular(3)),
      Paint()
        ..color = PKColors.primario
        ..style = PaintingStyle.stroke
        ..strokeWidth = 2.2,
    );
    final lineP = Paint()
      ..color = PKColors.verdeNatural
      ..strokeWidth = 2.4
      ..strokeCap = StrokeCap.round;
    canvas.drawLine(const Offset(23, 41), const Offset(41, 41), lineP);
    canvas.drawLine(const Offset(23, 47), const Offset(35, 47), lineP);
  }

  void _drawServicios(Canvas canvas) {
    final top = Path()
      ..moveTo(32, 12)
      ..lineTo(56, 24)
      ..lineTo(32, 36)
      ..lineTo(8, 24)
      ..close();
    final crown = Path()
      ..moveTo(16, 28)
      ..lineTo(16, 41)
      ..quadraticBezierTo(16, 50, 32, 50)
      ..quadraticBezierTo(48, 50, 48, 41)
      ..lineTo(48, 28)
      ..lineTo(32, 36)
      ..close();
    canvas.drawPath(crown, Paint()..color = PKColors.primario);
    canvas.drawPath(top, Paint()..color = PKColors.verdeSecundario);
    canvas.drawPath(
      top,
      Paint()
        ..color = PKColors.primario
        ..style = PaintingStyle.stroke
        ..strokeWidth = 2.2
        ..strokeJoin = StrokeJoin.round,
    );
    canvas.drawLine(
      const Offset(52, 26),
      const Offset(52, 41),
      Paint()
        ..color = PKColors.amarilloDorado
        ..strokeWidth = 2.6
        ..strokeCap = StrokeCap.round,
    );
    canvas.drawCircle(const Offset(52, 43), 3.4, Paint()..color = PKColors.amarilloBrillante);
    canvas.drawCircle(const Offset(32, 24), 2.5, Paint()..color = PKColors.verdePastel);
  }

  void _drawOtros(Canvas canvas) {
    canvas.drawArc(
      const Rect.fromLTWH(22, 9, 20, 22),
      3.14159,
      3.14159,
      false,
      Paint()
        ..color = PKColors.primario
        ..style = PaintingStyle.stroke
        ..strokeWidth = 3.2
        ..strokeCap = StrokeCap.round,
    );
    final bag = Path()
      ..moveTo(14, 22)
      ..lineTo(50, 22)
      ..lineTo(53, 51)
      ..quadraticBezierTo(53.2, 55.6, 48.8, 55.6)
      ..lineTo(15.2, 55.6)
      ..quadraticBezierTo(10.8, 55.6, 11, 51)
      ..close();
    canvas.drawPath(bag, Paint()..color = PKColors.verdeSecundario);
    canvas.drawPath(
      bag,
      Paint()
        ..color = PKColors.primario
        ..style = PaintingStyle.stroke
        ..strokeWidth = 2.2
        ..strokeJoin = StrokeJoin.round,
    );
    // Estrella dorada en la bolsa
    final star = Path()
      ..moveTo(32, 31)
      ..lineTo(34.2, 35.6)
      ..lineTo(39.2, 36.3)
      ..lineTo(35.6, 39.8)
      ..lineTo(36.5, 44.8)
      ..lineTo(32, 42.4)
      ..lineTo(27.5, 44.8)
      ..lineTo(28.4, 39.8)
      ..lineTo(24.8, 36.3)
      ..lineTo(29.8, 35.6)
      ..close();
    canvas.drawPath(star, Paint()..color = PKColors.amarilloBrillante);
  }

  @override
  bool shouldRepaint(covariant _CategoryArtPainter oldDelegate) => oldDelegate.tipo != tipo;
}
