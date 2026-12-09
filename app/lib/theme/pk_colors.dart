import 'package:flutter/material.dart';

/// ──────────────────────────────────────────────────────────────────────────
/// PK_COLORS — Tokens de color centralizados de PuntoKampus
/// Paleta oficial verde bosque, crema cálida y acentos pastel.
/// ──────────────────────────────────────────────────────────────────────────
class PKColors {
  PKColors._();

  // ── Marca ───────────────────────────────────────────────────────────────
  static const Color primario           = Color(0xFF165536); // --verde-principal
  static const Color verdeSecundario    = Color(0xFF256C45); // --verde-secundario
  static const Color verdeOscuro        = Color(0xFF19291D); // --verde-oscuro
  static const Color verdeNatural       = Color(0xFF629961); // --verde-natural
  static const Color primarioPresionado = Color(0xFF256C45);
  static const Color primarioSuave      = Color(0xFFE3EBD9); // --verde-pastel
  static const Color primarioSuaveTexto = Color(0xFF165536);
  static const Color sobrePrimario      = Color(0xFFFFFFFF); // Texto sobre botón verde

  // ── Superficies y neutros ───────────────────────────────────────────────
  static const Color fondo              = Color(0xFFF8F4E9); // --crema
  static const Color tarjeta            = Color(0xFFFFFFFF); // --blanco
  static const Color beige              = Color(0xFFE6DBB2); // --beige
  static const Color grisClaro          = Color(0xFFD9D9D9); // --gris-claro

  // ── Acentos y pasteles ──────────────────────────────────────────────────
  static const Color amarilloDorado     = Color(0xFFF1AA1F); // --amarillo-dorado
  static const Color amarilloBrillante  = Color(0xFFFCC42F); // --amarillo-brillante
  static const Color lilaPastel         = Color(0xFFEADFF2); // --lila-pastel
  static const Color duraznoPastel      = Color(0xFFFCE2C5); // --durazno-pastel
  static const Color azulPastel         = Color(0xFFDCE9F5); // --azul-pastel
  static const Color verdePastel        = Color(0xFFE3EBD9); // --verde-pastel

  // ── Textos e interacción ────────────────────────────────────────────────
  static const Color titulo             = Color(0xFF19291D); // --texto-principal
  static const Color secundario         = Color(0xFF5B6656); // --texto-secundario
  static const Color secundarioFuerte   = Color(0xFF5B6656);
  static const Color iconoInactivo      = Color(0xFF777777); // --icono-inactivo
  static const Color borde              = Color(0xFFE5E0D6); // Bordes suaves
  static const Color alerta             = Color(0xFFD56716); // Favoritos / alerta
  static const Color notificacion       = Color(0xFFD81614); // Notificación nueva

  // ── Estados positivos ───────────────────────────────────────────────────
  static const Color okFondo            = Color(0xFFE3EBD9); // --verde-pastel
  static const Color okTexto            = Color(0xFF165536); // --verde-principal

  // ── Errores ─────────────────────────────────────────────────────────────
  static const Color error              = Color(0xFFD81614); // --notificacion
  static const Color errorFondo         = Color(0xFFFDECEC);

  // ── Avisos ──────────────────────────────────────────────────────────────
  static const Color avisoFondo         = Color(0xFFFCE2C5); // --durazno-pastel
  static const Color avisoTexto         = Color(0xFFD56716); // --alerta
  static const Color avisoTextoOscuro   = Color(0xFF8A3E08);

  // ── Neutro / deshabilitado ──────────────────────────────────────────────
  static const Color neutroFondo        = Color(0xFFEFEAE0);
  static const Color deshabilitado      = Color(0xFFD9D9D9); // --gris-claro
  static const Color deshabilitadoTexto = Color(0xFF777777); // --icono-inactivo

  // ── Overlay de modal ────────────────────────────────────────────────────
  static const Color modalOverlay       = Color(0x6619291D); // --verde-oscuro al 40%
}
