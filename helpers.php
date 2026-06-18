<?php

function statusDisponibilidade(int $quantidade): string {
    if ($quantidade > 0) {
        return 'Disponível';
    }
    return 'Indisponível';
}