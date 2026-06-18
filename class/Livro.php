<?php
class Livro
{
    private string $titulo;
    private string $autor;
    private int $codigo;
    private int $anoPublicacao;
    private int $quantidadeDisponivel;

    public function __construct(
        string $titulo,
        string $autor,
        int $codigo,
        int $anoPublicacao,
        int $quantidadeDisponivel,
    ) {
        $this->titulo = $titulo;
        $this->autor = $autor;
        $this->codigo = $codigo;
        $this->anoPublicacao = $anoPublicacao;
        $this->quantidadeDisponivel = $quantidadeDisponivel;

    }
    public function getTitulo(): string {
        return $this->titulo;
    }

    public function getAutor(): string {
        return $this->autor;
    }

    public function getCodigo(): int {
        return $this->codigo;
    }

    public function getAnoPublicacao(): int {
        return $this->anoPublicacao;
    }

    public function getQuantidadeDisponivel(): int {
        return $this->quantidadeDisponivel;
    }

    public function estaDisponivel(): bool {
        return $this->quantidadeDisponivel > 0;
    }

    public function getResumo(): string {
        return $this->titulo . ' - ' . $this->autor . ' - '  . $this->anoPublicacao;
    }



}