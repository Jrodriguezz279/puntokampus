import 'package:flutter/material.dart';
import 'package:flutter_test/flutter_test.dart';
import 'package:puntokampus/main.dart';
import 'package:puntokampus/models/tienda.dart';
import 'package:puntokampus/services/deep_link_service.dart';
import 'package:puntokampus/theme/theme.dart';
import 'package:puntokampus/widgets/pk_category_art.dart';
import 'package:puntokampus/widgets/pk_components.dart';

void main() {
  Widget crearTestApp(Widget child) {
    return MaterialApp(
      theme: PKTheme.light,
      home: Scaffold(body: child),
    );
  }

  group('PuntoKampus UI Smoke Tests', () {
    testWidgets('renderiza barra de navegacion principal', (WidgetTester tester) async {
      await tester.pumpWidget(const PuntoKampusApp());
      expect(find.text('Vitrina'), findsOneWidget);
      expect(find.text('Favoritos'), findsOneWidget);
      expect(find.text('Mis pedidos'), findsOneWidget);
      expect(find.text('Mi tienda'), findsOneWidget);
      expect(find.text('Cuenta'), findsOneWidget);
    });

    testWidgets('PKBotonPrimario renderiza texto y responde a tap', (WidgetTester tester) async {
      bool pulsado = false;
      await tester.pumpWidget(crearTestApp(
        PKBotonPrimario(
          texto: 'Comprar',
          onPressed: () => pulsado = true,
        ),
      ));

      expect(find.text('Comprar'), findsOneWidget);
      await tester.tap(find.text('Comprar'));
      expect(pulsado, isTrue);
    });

    testWidgets('PKBotonSecundario renderiza texto', (WidgetTester tester) async {
      await tester.pumpWidget(crearTestApp(
        PKBotonSecundario(
          texto: 'Cancelar',
          onPressed: () {},
        ),
      ));

      expect(find.text('Cancelar'), findsOneWidget);
    });

    testWidgets('PKTarjeta muestra contenido hijo', (WidgetTester tester) async {
      await tester.pumpWidget(crearTestApp(
        const PKTarjeta(
          child: Text('Contenido tarjeta'),
        ),
      ));

      expect(find.text('Contenido tarjeta'), findsOneWidget);
    });

    testWidgets('PKCampoEtiquetado muestra etiqueta y campo', (WidgetTester tester) async {
      await tester.pumpWidget(crearTestApp(
        const PKCampoEtiquetado(
          etiqueta: 'Correo institucional',
          hint: 'ejemplo@utb.edu.ec',
        ),
      ));

      expect(find.text('Correo institucional'), findsOneWidget);
      expect(find.byType(TextFormField), findsOneWidget);
    });

    testWidgets('Insignias Matriculado y Saco 10 renderizan correctamente', (WidgetTester tester) async {
      await tester.pumpWidget(crearTestApp(
        Column(
          children: const [
            PKInsigniaMatriculado(),
            PKInsigniaSaco10(),
          ],
        ),
      ));

      expect(find.text('Matriculado'), findsOneWidget);
      expect(find.text('Sacó 10'), findsOneWidget);
    });

    testWidgets('PKPastillaEstado renderiza estados', (WidgetTester tester) async {
      await tester.pumpWidget(crearTestApp(
        Column(
          children: const [
            PKPastillaEstado(estado: EstadoPedido.pendiente),
            PKPastillaEstado(estado: EstadoPedido.entregado),
          ],
        ),
      ));

      expect(find.text('Pendiente'), findsOneWidget);
      expect(find.text('Entregado'), findsOneWidget);
    });

    testWidgets('PKEstadoVacio muestra titulo y subtitulo', (WidgetTester tester) async {
      await tester.pumpWidget(crearTestApp(
        const PKEstadoVacio(
          icono: Icons.inbox,
          titulo: 'No hay nada aquí',
          subtitulo: 'Intenta después',
        ),
      ));

      expect(find.text('No hay nada aquí'), findsOneWidget);
      expect(find.text('Intenta después'), findsOneWidget);
    });

    testWidgets('PKEstadoError muestra mensaje de error y boton reintentar', (WidgetTester tester) async {
      bool reintentado = false;
      await tester.pumpWidget(crearTestApp(
        PKEstadoError(
          mensaje: 'Fallo de red',
          onReintentar: () => reintentado = true,
        ),
      ));

      expect(find.text('Fallo de red'), findsOneWidget);
      expect(find.text('Reintentar'), findsOneWidget);
      await tester.tap(find.text('Reintentar'));
      expect(reintentado, isTrue);
    });

    testWidgets('PKEsqueleto renderiza correctamente', (WidgetTester tester) async {
      await tester.pumpWidget(crearTestApp(
        const PKEsqueleto(height: 100),
      ));

      expect(find.byType(PKEsqueleto), findsOneWidget);
    });

    testWidgets('PKColors usa la paleta verde bosque y crema actualizada', (WidgetTester tester) async {
      expect(PKColors.primario, const Color(0xFF165536));
      expect(PKColors.verdeSecundario, const Color(0xFF256C45));
      expect(PKColors.fondo, const Color(0xFFF8F4E9));
      expect(PKColors.titulo, const Color(0xFF19291D));
      expect(PKColors.alerta, const Color(0xFFD56716));
      expect(PKColors.notificacion, const Color(0xFFD81614));
    });

    testWidgets('PKSplashScreen muestra carga con mascota y navega', (WidgetTester tester) async {
      await tester.pumpWidget(const MaterialApp(
        home: PKSplashScreen(
          duration: Duration(milliseconds: 200),
          nextScreen: Scaffold(body: Text('Listo')),
        ),
      ));

      expect(find.byType(PKCargandoMascota), findsOneWidget);
      await tester.pump(const Duration(milliseconds: 300));
      await tester.pumpAndSettle();
      expect(find.text('Listo'), findsOneWidget);
    });

    testWidgets('Tienda textoEstrellas muestra 0.0 (0) sin calificaciones y promedio cuando existe', (WidgetTester tester) async {
      final tiendaNueva = Tienda(
        id: 1,
        usuarioId: 10,
        nombre: 'Dulce Campus',
        slug: 'dulce-campus',
      );
      expect(tiendaNueva.textoEstrellas, '0.0 (0)');

      final tiendaCalificada = Tienda(
        id: 2,
        usuarioId: 11,
        nombre: 'Café UTB',
        slug: 'cafe-utb',
        estrellasPromedio: 4.8,
        estrellasTotal: 120,
      );
      expect(tiendaCalificada.textoEstrellas, '4.8 (120)');
    });

    testWidgets('PKCategoryArt renderiza ilustraciones vectoriales por categoria', (WidgetTester tester) async {
      await tester.pumpWidget(crearTestApp(
        const Row(
          children: [
            PKCategoryArt(nombre: 'todas'),
            PKCategoryArt(nombre: 'Comida'),
            PKCategoryArt(nombre: 'Postres y dulces'),
            PKCategoryArt(nombre: 'Bebidas'),
            PKCategoryArt(nombre: 'Ropa y accesorios'),
            PKCategoryArt(nombre: 'Tecnología'),
            PKCategoryArt(nombre: 'Útiles y papelería'),
            PKCategoryArt(nombre: 'Servicios'),
            PKCategoryArt(nombre: 'Otros'),
          ],
        ),
      ));

      expect(find.byType(PKCategoryArt), findsNWidgets(9));
    });

    test('DeepLinkService parsea App Links HTTPS y esquema puntokampus de confirmacion QR', () {
      final httpsLink = DeepLinkService.parseConfirmacionUri(
        Uri.parse('https://puntokampus-app.onrender.com/app/pedidos/PK-9A2B3C/confirmar?c=4829'),
      );
      expect(httpsLink, isNotNull);
      expect(httpsLink!.codigoPedido, 'PK-9A2B3C');
      expect(httpsLink.codigoEntrega, '4829');

      final schemeLink = DeepLinkService.parseConfirmacionUri(
        Uri.parse('puntokampus://confirmar-entrega?codigo=PK-XYZ999&c=1024'),
      );
      expect(schemeLink, isNotNull);
      expect(schemeLink!.codigoPedido, 'PK-XYZ999');
      expect(schemeLink.codigoEntrega, '1024');

      final ignored = DeepLinkService.parseConfirmacionUri(
        Uri.parse('https://puntokampus-app.onrender.com/app/tienda/dulce-campus'),
      );
      expect(ignored, isNull);
    });
  });
}
