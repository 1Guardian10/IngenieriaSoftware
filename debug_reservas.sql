-- Script para verificar el estado de las reservas y asientos
-- Ejecuta esto en tu base de datos para ver qué está pasando

-- Ver todos los viajes con sus reservas
SELECT 
    v.id as viaje_id,
    v.fecha_salida,
    v.estado as viaje_estado,
    ve.placa,
    r.id as reserva_id,
    r.estado as reserva_estado,
    GROUP_CONCAT(a.numero ORDER BY a.numero) as asientos_reservados
FROM viajes v
LEFT JOIN vehiculos ve ON v.id_vehiculo = ve.id
LEFT JOIN reservas r ON r.id_viaje = v.id
LEFT JOIN asiento_reserva ar ON ar.id_reserva = r.id
LEFT JOIN asientos a ON a.id = ar.id_asiento
GROUP BY v.id, r.id
ORDER BY v.id DESC, r.id DESC;

-- Ver asientos y sus reservas
SELECT 
    a.id as asiento_id,
    a.numero,
    a.id_vehiculo,
    ve.placa,
    r.id as reserva_id,
    r.estado as reserva_estado,
    r.id_viaje
FROM asientos a
LEFT JOIN vehiculos ve ON a.id_vehiculo = ve.id
LEFT JOIN asiento_reserva ar ON ar.id_asiento = a.id
LEFT JOIN reservas r ON r.id = ar.id_reserva
ORDER BY a.id_vehiculo, a.numero;
