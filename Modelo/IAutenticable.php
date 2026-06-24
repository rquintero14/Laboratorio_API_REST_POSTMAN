<?php
interface IAutenticable {
    public function hashearPassword(string $password): string;
    public function verificarPassword(string $password, string $hash): bool;
}