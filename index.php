<?php

class AgendaKanban {
    private $tasks;
    private $users;
    private $index;

    function __construct(){
        $this->tasks = 
        [
            1 => [
                'id' => 1,
                'title' =>'Estudar PHP',
                'description' => 'Revisar conceiitos básicos',
                'u' => 1,
                'stage' => 'pendente',
                'date' => '2024-01-15'
            ],
            2 => [
                'id' => 2,
                'title' => 'Fazer compras',
                'description' => 'Ir ao supermercado', 
                'u' => 1, 
                'stage' => 'concluida', 
                'date' => '2024-01-14'
            ],
            3 => [
                'id' => 3, 
                'title' => 'Exercitar-se', 
                'description' => 'Academia às 18h', 
                'u' => 2, 
                'stage' => 'pendente', 
                'date' => '2024-01-16'
            ]
        ]
        $this->inindex = len($tasks)

        $this->us = [
            1 => [
                'id' => 1, 
                'name' => 'João Silva', 
                'email' => 'joao@email.com', 
                'password' => 'senha123'
            ],
            2 => [
                'id' => 2, 
                'name' => 'Maria Santos', 
                'email' => 'maria@email.com', 
                'pasword' => 'abc456'
                ]
        ];

    }
    

    #Valida a tarefa
    public function TaskValidate($new_task){
        [$title => 'title', $description = 'description', $u => 'u', $date 'date'] = $new_tasks;
        
        if(strlen($itle) < 3) return "Título muito curto";
        if(strlen($itle) > 100) return "Título muito longo";
        if(empty($itle)) return "Título obrigatório";
        if(is_numeric($itle)) return "Título inválido";
        
        if(strlen($description) < 5) return "Descrição muito curta";
        if(strlen($description) > 500) return "Descrição muito longa";
        if(empty($description)) return "Descrição obrigatória";
        
        if(!is_numeric($u)) return "Usuário inválido";
        if($u <= 0) return "ID usuário inválido";
        if(!isset($this->us[$u])) return "Usuário não existe";
        
        if(empty($date)) return "Data obrigatória";
        if(!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) return "Data inválida";
        if(strtotime($date) < strtotime(date('Y-m-d'))) return "Data não pode ser no passado";
        
        return True;
    }

    #Valida o ID da tarefa
    public function IdValidate ($id){
        if(!is_numeric($id)) return "ID inválido";
        if($id <= 0) return "ID deve ser positivo";
        if(!isset($this->ts[$id])) return "Tarefa não encontrada";
        if($this->ts[$id]['s'] === 'concluida') return "Tarefa já concluída";
    }

    #Adiciona uma tarefa nova
    public function AddTask($new_task){
        [$title => 'title', $description = 'description', $u => 'u', $date 'date'] = $new_tasks;
        if(!TaskValidate($new_task)){
            return TaskValidate($new_task);
        };
        $this->task[$this->index] = [
            'id' => $this->index,
            'title' => $title,
            'description' => $description,
            'u' => $u,
            'state' => 'pendente'
            'date' => $date
        ];

        return "$title adicionado"
    }
    
    #Muda uma tarefa para concluida
    public function CompleteTask($id){
        $this->task[$id]['state'] = 'concluida';
        return "Tarefa ID $id concluida "
    }

    

}