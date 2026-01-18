<?php
$itens = [
  ['href' => '#projetos', 'texto' => 'Projetos'],
  ['href' => 'https://github.com', 'texto' => 'Github'],
  ['href' => 'https://br.linkedin.com', 'texto' => 'LinkedIn'],
];
?>

<header class="mx-auto max-w-screen-lg px-3 py-6 flex items-center justify-between">
  <!-- Logo -->
  <div class="font-bold text-xl text-cyan-600">
    <h1>👨🏽‍💻 My Portfolio</h1>
  </div>

  <!-- Links -->
  <div>
    <ul class="flex gap-x-3 font-medium">
      <?php foreach ($itens as $item): ?>
        <li>
          <a href="<?php echo $item['href'] ?>" class="hover:underline" target="_blank">
            <?php echo $item['texto'] ?>
          </a>
        </li>
      <?php endforeach; ?>
    </ul>
  </div>
</header>