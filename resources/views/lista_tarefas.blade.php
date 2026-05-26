<h1>Minhas Tarefas</h1>
<ul>
    @foreach($tarefas as $tarefa)
        <li>
            {{ $tarefa }} 
            @if($loop->first)
                <strong>(Prioridade!)</strong>
            @endif
        </li>
    @endforeach
</ul>