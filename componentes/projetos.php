<?php
$itens = [
  [
    "titulo" => "Meu Portfolio",
    "finalizado" => false,
    "ano" => 2025,
    "descricao" => "Meu primeiro Portfolio. Escrito em PHP e HTML.",
    "stack" => ["PHP", "HTML", "CSS", "JS"],
    "img" => ""
  ],
  [
    "titulo" => "Lista de Tarefas",
    "finalizado" => true,
    "ano" => 2025,
    "descricao" => "Lista de Tarefas. Escrito em PHP e HTML.",
    "stack" => ["PHP", "HTML", "CSS", "JS"],
    "img" => ""
  ],
  [
    "titulo" => "Controle de Leitura de Livros",
    "finalizado" => true,
    "ano" => 2025,
    "descricao" => "Lista de livros. Escrito em PHP e HTML.",
    "stack" => ["PHP", "HTML", "CSS", "JS"],
    "img" => ""
  ],
  [
    "titulo" => "Mais um Projeto",
    "finalizado" => false,
    "ano" => 2025,
    "descricao" => "Projeto secreto em andamento. Escrito em PHP e HTML.",
    "stack" => ["PHP", "HTML", "CSS", "JS"],
    "img" => ""
  ],
];

function hasAprove($item)
{
  if ($item) {
    return '✅';
  }

  return '⛔️';
};
?>

<!-- Projeto -->

<?php foreach ($itens as $item): ?>
  <div class="bg-slate-800 rounded-lg p-3 flex items-center">
    <div class="w-1/5 flex items-center justify-middle">
      <img src="<?php echo $item['img']; ?>" class="h-10" />
    </div>
    <div class="w-4/5 space-y-3">
      <div class="flex gap-3 justify-between">
        <h1 class="font-semibold text-xl">
          <?php echo hasAprove($item['finalizado']); ?>
          <?php echo $item['titulo'] ?>
          <span class="text-xs text-gray-400 opacity-50 italic">
            <?php if ($item['finalizado']): ?>
              ( Finalizado em <?php echo $item['ano'] ?> )
            <?php else: ?>
              ( Em progresso )
            <?php endif; ?>
          </span>
        </h1>

        <div class="space-x-1">
          <?php $colors = ['fuchsia', 'lime', 'sky', 'rose', 'amber', 'teal', 'purple'];
          foreach ($item['stack'] as $posicao => $stack): ?>
            <span class="bg-<?php echo $colors[$posicao] ?>-400 text-<?php echo $colors[$posicao] ?>-900 rounded-md px-2 py-1 font-semibold text-xs">
              <?php echo $stack ?>
            </span>
          <?php endforeach; ?>
        </div>
      </div>

      <p class="leading-6">
        <?php echo $item['descricao'] ?>
      </p>

    </div>
  </div>

<?php endforeach; ?>