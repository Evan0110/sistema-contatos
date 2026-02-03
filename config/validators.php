<?php

function validateContact($data)
{
    $errors = [];

    // Nome
    if (empty(trim($data['name']))) {
        $errors[] = "Nome é obrigatório.";
    }

    // Telefone
    if (empty(trim($data['phone']))) {
        $errors[] = "Telefone é obrigatório.";
    } elseif (strlen(trim($data['phone'])) < 8) {
        $errors[] = "Telefone deve ter pelo menos 8 dígitos.";
    }

    // Email
    if (empty(trim($data['email']))) {
        $errors[] = "Email é obrigatório.";
    } elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Formato de email inválido.";
    }

    return $errors;
}

