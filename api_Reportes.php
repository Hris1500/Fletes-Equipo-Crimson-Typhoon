<?php

function filtrosReporte($entrada) {
    $leer = fn($campo) => is_string($entrada[$campo] ?? null)
        ? trim($entrada[$campo])
        : "";

    $inicio = $leer("inicio");
    $fin = $leer("fin");
    $estatus = $leer("estatus");
    $filtros = [];

    foreach ([
        "inicio" => [$inicio, "f.fecha_salida >= :inicio"],
        "fin" => [$fin, "f.fecha_salida <= :fin"]
    ] as $campo => [$fecha, $condicion]) {
        if ($fecha === "") {
            continue;
        }

        if (!fechaValida($fecha)) {
            responderFletes(400, ["error" => "La fecha de $campo no es válida."]);
        }

        $filtros[$condicion] = [":$campo", $fecha];
    }

    if ($inicio !== "" && $fin !== "" && $fin < $inicio) {
        responderFletes(400, [
            "error" => "La fecha final no puede ser anterior a la inicial."
        ]);
    }

    if ($estatus !== "") {
        if (!in_array($estatus, ESTATUS_FLETE, true)) {
            responderFletes(400, ["error" => "El estatus no es válido."]);
        }

        $filtros["f.estatus = :estatus"] = [":estatus", $estatus];
    }

    foreach (["id_cliente", "id_chofer"] as $campo) {
        if ($leer($campo) !== "") {
            $filtros["f.$campo = :$campo"] = [":$campo", validarIdFlete($leer($campo))];
        }
    }

    return $filtros;
}
