import 'package:flutter/material.dart';

/// ──────────────────────────────────────────────────────────────────────────
/// PK_RADII — Radios de borde centralizados
/// ──────────────────────────────────────────────────────────────────────────
class PKRadii {
  PKRadii._();
  static const double tarjeta    = 20;
  static const double boton      = 14;
  static const double campo      = 14;
  static const double chip       = 999;
  static const double imagen     = 14;
  static const double modal      = 24;

  static BorderRadius get tarjetaAll => BorderRadius.circular(tarjeta);
  static BorderRadius get botonAll   => BorderRadius.circular(boton);
  static BorderRadius get campoAll   => BorderRadius.circular(campo);
  static BorderRadius get chipAll    => BorderRadius.circular(chip);
  static BorderRadius get imagenAll  => BorderRadius.circular(imagen);
  static BorderRadius get modalTop   => const BorderRadius.vertical(top: Radius.circular(modal));
}

/// ──────────────────────────────────────────────────────────────────────────
/// PK_SHADOWS — Sombra suave única
/// ──────────────────────────────────────────────────────────────────────────
class PKShadows {
  PKShadows._();
  static const List<BoxShadow> tarjeta = [
    BoxShadow(
      color: Color(0x0D19291D), // verde oscuro 5%
      offset: Offset(0, 4),
      blurRadius: 16,
      spreadRadius: -2,
    ),
    BoxShadow(
      color: Color(0x0819291D), // profundidad sutil
      offset: Offset(0, 12),
      blurRadius: 28,
      spreadRadius: -6,
    ),
  ];
}

/// ──────────────────────────────────────────────────────────────────────────
/// PK_SPACING — Espaciado en múltiplos de 4
/// ──────────────────────────────────────────────────────────────────────────
class PKSpacing {
  PKSpacing._();
  static const double xs   = 4;
  static const double sm   = 8;
  static const double md   = 12;
  static const double base = 16;
  static const double lg   = 24;
  static const double xl   = 32;
  static const double xxl  = 48;

  /// Margen lateral de pantalla
  static const double screenH = 16;
  /// Separación entre secciones
  static const double section = 24;
}

/// ──────────────────────────────────────────────────────────────────────────
/// PK_BREAKPOINTS — Anchos para diseño responsivo (LayoutBuilder / MediaQuery)
/// ──────────────────────────────────────────────────────────────────────────
class PKBreakpoints {
  PKBreakpoints._();
  /// < 600: móvil
  static const double mobile  = 600;
  /// 600–1024: tableta
  static const double tablet  = 1024;
  /// > 1024: escritorio
}
