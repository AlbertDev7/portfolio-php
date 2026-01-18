<?php 
$itens = [
  ['href' => 'https://br.linkedin.com', 'src' => '/img/linkedin.png', 'alt' => 'LinkedIn'],
  ['href' => 'https://www.youtube.com', 'src' => '/img/youtube.png', 'alt' => 'YouTube'],
];
?>

<section class="flex gap-x-3">
      <!-- Título e Descrição -->
      <div class="w-2/3">
        <h1 class="text-3xl font-bold">Oi, meu nome é James!</h1>
        <p class="text-xl leading-6 mt-6">
          Falando um pouco sobre mim, sou um desenvolvedor web que adora criar coisas novas e aprender novas tecnologias.
          Especializado em HTML, CSS, Jasvascript e Vue.
        </p>
        <ul class="flex gap-x-3 mt-3">
          <?php foreach($itens as $item): ?>
            <li>
              <a href="<?php echo $item['href'] ?>" target="_blank">
                <img class="h-8 hover:animate-bounce" src="<?php echo $item['src'] ?>" alt="<?php echo $item['alt'] ?>" srcset="">
              </a>
            </li>
          <?php endforeach; ?>
        </ul>
      </div>
  
      <!-- Imagem -->
      <div class="w-1/3 flex items-center justify-center">
        <div>
          <img class="h-60 -mt-6 hover:animate-pulse" src="/img/avatar.svg" alt="Foto Rafael Lunardelli">
        </div>
      </div>
    </section>