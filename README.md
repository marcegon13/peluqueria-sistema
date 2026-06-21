# ERP de Gestión Comercial Integral - Transformación Digital & Migración

Sistema de Planificación de Recursos Empresariales (ERP) diseñado para la administración total de salones profesionales, cubriendo de forma modular el flujo de caja blindado, la liquidación de comisiones y la gestión operativa interna.

## 🏗️ Ingeniería de Migración: Alta Performance (En Desarrollo)
El sistema cuenta con una base funcional previa en un stack tradicional (**PHP, MySQL, JavaScript y WampServer**). Para responder a demandas modernas de concurrencia, eliminar la deuda técnica de consistencia en base de datos y asegurar conectividad híbrida, estoy liderando la reingeniería completa hacia una arquitectura desacoplada de última generación:

* **Core Backend de Servicios:** Implementación en **Go (Golang)** utilizando rutas nativas y sentencias preparadas para procesar reglas de negocio a alta velocidad.
* **Terminal de Caja Local:** Interfaz de escritorio nativa desarrollada en **.NET 8 (C#)**, diseñada bajo premisas estilísticas corporativas limpias (predominancia de blancos y acentos lavanda) para optimizar la usabilidad en la recepción.
* **Persistencia Transaccional Relacional:** Migración de datos hacia **PostgreSQL** mediante un pool de conexiones seguro para garantizar consistencia absoluta en auditorías de caja.

## 🎯 Módulos del Sistema y Alcance Comercial (ERP Completo)

El sistema resuelve la operación integral del negocio en tiempo real, transformando los scripts aislados en un ecosistema interconectado y robusto:

* **🗂️ Gestión de Personal Unificado (Estilistas & Manicuras):** Centralización de profesionales en un único motor de datos. Clasificación dinámica por especialidad (Colorimetría, Manicuría, Coiffeur) y asignación de reglas de negocio unificadas.
* **💰 Motor de Comisiones Automatizado:** Liquidación exacta en tiempo real basada en el esquema del **50% por servicio realizado**, eliminando planillas manuales y errores de cálculo en la recepción.
* **💵 Caja, Finanzas y Cierre Diario Estricto:** * Módulo de auditoría interna para el registro pormenorizado de movimientos (Ingresos y Egresos).
  * Clasificación multifp para el desglose de formas de pago (Efectivo, Tarjeta, Billetera Virtual/Mercado Pago).
  * Arqueo y **Cierre de Caja Definitivo** con persistencia relacional blindada para evitar fugas de capital o tablas huérfanas.
* **📋 Recepción de Clientes y Órdenes Internas:** Flujo dinámico para la apertura de órdenes de trabajo en el mostrador. Búsqueda inteligente de clientes por nombre, teléfono o email, y derivación directa al profesional asignado.
* **🏷️ Catálogo de Servicios y Lista de Precios:** Configuración de prestaciones con actualización de valores en vivo, vinculando costos de venta con el tipo de profesional habilitado para ejecutarlo.
* **📦 Control de Inventario y Stock Crítico:** Gestión de productos de reventa e insumos internos (shampoos, tinturas, esmaltes) con alertas de stock mínimo para evitar quiebres durante la jornada laboral.
* **📊 Panel de Gestión General (Dashboard):** Métricas comerciales clave visibles en un solo golpe de vista: producción mensual, ingresos totales, balance de caja limpio y gráficos de evolución de producción de los últimos 7 días.
