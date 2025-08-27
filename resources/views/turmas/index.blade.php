 @forelse($turma as $turma)

     <p>({$turma->nome}) | ({$turma->ano})</p>
 @empty
    <p> Nada a exibir
     @endforelse