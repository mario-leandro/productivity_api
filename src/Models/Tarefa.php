<?php

namespace App\Models;

class Tarefa
{
    private int $id;
    private string $titulo;
    private string $descricao;
    private string $status;
    private string $prioridade;
    private bool $concluida;

    public function __construct(int $id, string $titulo, string $descricao, string $status, string $prioridade, bool $concluida)
    {
        $this->id = $id;
        $this->titulo = $titulo;
        $this->descricao = $descricao;
        $this->status = $status;
        $this->prioridade = $prioridade;
        $this->concluida = $concluida;
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getTitulo(): string
    {
        return $this->titulo;
    }

    public function getDescricao(): string
    {
        return $this->descricao;
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    public function getPrioridade(): string
    {
        return $this->prioridade;
    }

    public function isConcluida(): bool
    {
        return $this->concluida;
    }

    public function setId(int $id)
    {
        $this->id = $id;
    }

    public function setTitulo(string $titulo)
    {
        $this->titulo = $titulo;
    }

    public function setDescricao(string $descricao)
    {
        $this->descricao = $descricao;
    }

    public function setStatus(string $status)
    {
        $this->status = $status;
    }

    public function setPrioridade(string $prioridade)
    {
        $this->prioridade = $prioridade;
    }

    public function setConcluida(bool $concluida)
    {
        $this->concluida = $concluida;
    }
}