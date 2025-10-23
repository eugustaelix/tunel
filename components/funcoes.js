function initPesquisa() {
  const apiKey = "e293e84786f06c94bf36414cc9240da4";
  const inputPesquisa = document.getElementById("pesquisa");
  const divBusca = document.getElementById("busca");

  // No initPesquisa, junto com o evento de input, adicione:
  document
    .getElementById("limpar-pesquisa")
    .addEventListener("click", function () {
      inputPesquisa.value = "";
      sessionStorage.removeItem("ultimaPesquisa");
      divBusca.innerHTML = "";
    });

  if (!inputPesquisa || !divBusca) return;

  // 🔄 Restaurar pesquisa salva
  const pesquisaSalva = sessionStorage.getItem("ultimaPesquisa");
  if (pesquisaSalva) {
    inputPesquisa.value = pesquisaSalva;
    searchMovies(pesquisaSalva); // Executa a busca automaticamente
  }

  // 🔍 Busca na API (multi — filmes e séries)
  async function searchMovies(query) {
    if (!query) {
      divBusca.innerHTML = "";
      sessionStorage.removeItem("ultimaPesquisa"); // Limpa se pesquisa for vazia
      return;
    }

    // 💾 Salva a pesquisa atual
    sessionStorage.setItem("ultimaPesquisa", query);

    const url = `https://api.themoviedb.org/3/search/multi?api_key=${apiKey}&query=${encodeURIComponent(
      query
    )}&language=pt-BR`;

    try {
      const response = await fetch(url);
      const data = await response.json();
      displayResults(data.results);
    } catch (error) {
      console.error("Erro na busca:", error);
    }
  }

  // 🎬 Busca detalhes extras (sinopse, gênero, duração etc)
  async function getContentDetails(id, type) {
    const url = `https://api.themoviedb.org/3/${type}/${id}?api_key=${apiKey}&language=pt-BR`;
    const response = await fetch(url);
    return await response.json();
  }

  // 🧱 Monta o card de cada resultado
  async function displayResults(results) {
    divBusca.innerHTML = "";
    const query = inputPesquisa.value.trim().toLowerCase();
    const seen = new Set();

    for (const result of results) {
      if (!result.poster_path) continue;
      const title = (result.title || result.name || "").trim();
      if (!title.toLowerCase().startsWith(query)) continue; // precisa começar com o termo exato

      const type = result.media_type === "tv" ? "tv" : "movie";
      const details = await getContentDetails(result.id, type);

      // Evita duplicados
      const contentId = type === "movie" ? details.imdb_id : details.id;
      if (!contentId || seen.has(contentId)) continue;
      seen.add(contentId);

      // Dados principais
      const capaUrl = `https://images.weserv.nl/?url=image.tmdb.org/t/p/w500${result.poster_path}`;

      const generos =
        (details.genres || []).map((g) => g.name).join(", ") || "—";
      const nota = details.vote_average?.toFixed(1) || "—";
      const duracao =
        type === "movie"
          ? details.runtime
            ? `${Math.floor(details.runtime / 60)}h ${details.runtime % 60}min`
            : "—"
          : details.episode_run_time?.[0]
          ? `${Math.floor(details.episode_run_time[0] / 60)}h ${
              details.episode_run_time[0] % 60
            }min`
          : "—";
      const ano = (details.release_date || details.first_air_date || "").slice(
        0,
        4
      );
      const sinopse = details.overview || "Sem sinopse disponível no momento.";

      // Cria dinamicamente o elemento principal
      const wrapper = document.createElement("div");
      wrapper.classList.add("busca-obra");

      // Capa
      const capa = document.createElement("div");
      capa.classList.add("busca-obra-capa");
      capa.style.backgroundImage = `url('${capaUrl}')`;

      // Aqui entra o ColorThief
      const img = new Image();
      img.crossOrigin = "anonymous";
      img.src = capaUrl;
      img.onload = () => {
        try {
          const colorThief = new ColorThief();
          const [r, g, b] = colorThief.getColor(img);
          capa.style.boxShadow = `0px 4px 20px rgba(${r}, ${g}, ${b}, 0.2)`;
        } catch (e) {
          capa.style.boxShadow = "0px 4px 20px rgba(0, 0, 0, 0.1)"; // fallback
        }
      };

      // Parte de informações
      const infoHTML = `
  <div class="busca-obra-informacoes">
    <label class="busca-obra-nome">${title}</label>
    <label class="busca-obra-genero">${generos}</label>
    <div class="busca-obra-review">
      <div class="busca-obra-review-item">
        <div class="busca-obra-icone-estrela"></div>
        <label class="review-texto">${nota}</label>
      </div>
      <label class="review-texto">•</label>
      <div class="busca-obra-review-item">
        <div class="busca-obra-icone-duracao"></div>
        <label class="review-texto">${duracao}</label>
      </div>
      <label class="review-texto">•</label>
      <div class="busca-obra-review-item">
        <label class="review-texto">${ano}</label>
      </div>
    </div>
    <label class="busca-obra-sinopse">${sinopse}</label>
  </div>
`;

      wrapper.appendChild(capa);
      wrapper.insertAdjacentHTML("beforeend", infoHTML);

      // Cria o link
      const link = document.createElement("a");
      link.href = "#"; // evita comportamento padrão de link
      link.appendChild(wrapper);
      link.addEventListener("click", (e) => {
        e.preventDefault();

        // Passa o ID como parâmetro na URL
        const url = `paginas/assistir.php?obra_id=${contentId}&tipo=${type}`;

        if (typeof window.carregarPagina === "function") {
          window.carregarPagina(url, () => {
            if (typeof initAssistir === "function") initAssistir();
          });
        }

        // Esconde a navbar
        const navbar = document.getElementById("navbar");
        if (navbar) navbar.classList.add("navbar-esconde");
      });

      divBusca.appendChild(link);
    }
  }

  // ⌨️ Evento de digitação
  let debounceTimer;
  inputPesquisa.addEventListener("input", () => {
    clearTimeout(debounceTimer);
    debounceTimer = setTimeout(() => {
      searchMovies(inputPesquisa.value.trim());
    }, 500); // tempo de espera em ms (ajuste se quiser)
  });
}

function initAssistir() {
  const botaoVoltar = document.getElementById("assistir-botao-voltar");
  if (botaoVoltar) {
    botaoVoltar.addEventListener("click", () => {
      voltarPagina();
    });
  }

  const btnCurtir = document.getElementById("assistir-obra-curtir");
  if (btnCurtir) {
    const obraId = btnCurtir.getAttribute("data-obra-id");

    btnCurtir.addEventListener("click", async () => {
      try {
        const response = await fetch("components/curtir-obra.php", {
          method: "POST",
          headers: { "Content-Type": "application/json" },
          body: JSON.stringify({ obra_id: obraId }),
        });

        const data = await response.json();

        // Remove e readiciona a classe para reiniciar animação
        btnCurtir.classList.remove("active");
        void btnCurtir.offsetWidth; // força reflow

        if (data.curtido) {
          btnCurtir.classList.add("active");
        }
      } catch (error) {
        console.error("Erro ao curtir:", error);
      }
    });
  }
  const apiKey = "e293e84786f06c94bf36414cc9240da4";
  const apiUrlMovie = "https://api.themoviedb.org/3/movie/";
  const apiUrlTV = "https://api.themoviedb.org/3/tv/";

  const telaAssistir = document.querySelector(".tela-assistir");
  const imdbId = telaAssistir.getAttribute("data-obra-id");
  const tipo = telaAssistir.getAttribute("data-tipo");

  if (!imdbId) return;

  async function buscarFilmeOuSerie() {
    try {
      let url;
      if (tipo === "movie") {
        url = `${apiUrlMovie}${imdbId}?api_key=${apiKey}&language=pt-BR`;
      } else if (tipo === "tv") {
        url = `${apiUrlTV}${imdbId}?api_key=${apiKey}&language=pt-BR`;
      } else {
        return;
      }

      const response = await fetch(url);
      if (!response.ok) throw new Error("Erro ao buscar conteúdo");
      const data = await response.json();

      atualizarDetalhes(data, tipo);
    } catch (err) {
      console.error(err);
    }
  }

  function atualizarDetalhes(data, tipo) {
    const capaUrl = tipo === "movie" ? data.backdrop_path : data.backdrop_path;

    // Capa
    const imgCapa = document.getElementById("assistir-obra-capa");
    if (imgCapa) {
      imgCapa.style.backgroundImage = `url(https://image.tmdb.org/t/p/w500${capaUrl})`;
    }

    // Título
    const tituloElem = document.getElementById("assistir-obra-titulo");
    if (tituloElem)
      tituloElem.innerText = tipo === "movie" ? data.title : data.name;

    // Tipo: Filme ou Série
    const tipoElem = document.getElementById("assistir-obra-tipo");
    if (tipoElem) tipoElem.innerText = tipo === "movie" ? "FILME" : "SÉRIE";

    // Gênero
    const generoElem = document.getElementById("assistir-obra-genero");
    if (generoElem) {
      const generos = (data.genres || []).map((g) => g.name).join(", ") || "—";
      generoElem.innerText = generos;
    }

    // Sinopse
    const sinopseElem = document.getElementById("assistir-obra-sinopse");
    if (sinopseElem)
      sinopseElem.innerText = data.overview || "Sem descrição disponível";

    // Classificação indicativa
    const classificacaoElem = document.getElementById("classificacao");
    if (classificacaoElem) {
      if (tipo === "movie") {
        buscarClassificacaoFilme(data.id).then((rating) => {
          classificacaoElem.innerText = rating;
        });
      } else {
        buscarClassificacaoSerie(data.id).then((rating) => {
          classificacaoElem.innerText = rating;
        });
      }
    }

    // Ano de lançamento
    const anoElem = document.getElementById("ano-lancamento");
    if (anoElem) {
      const ano =
        tipo === "movie"
          ? data.release_date?.slice(0, 4)
          : data.first_air_date?.slice(0, 4);
      anoElem.innerText = ano || "—";
    }

    // Avaliação
    const avaliacaoElem = document.getElementById("avaliacao");
    if (avaliacaoElem)
      avaliacaoElem.innerText = data.vote_average?.toFixed(1) || "—";

    // Duração
    const duracaoElem = document.getElementById("duracao");
    if (duracaoElem) {
      let duracao;
      if (tipo === "movie") {
        duracao = data.runtime
          ? `${Math.floor(data.runtime / 60)}h ${data.runtime % 60}min`
          : "—";
      } else {
        duracao = data.episode_run_time?.[0]
          ? `${Math.floor(data.episode_run_time[0] / 60)}h ${
              data.episode_run_time[0] % 60
            }min`
          : "—";
      }
      duracaoElem.innerText = duracao;
    }
    // Ajusta player e links de iframe
    setIframeSrc(imdbId, tipo);
    fetchTrailer(data.id, tipo);
  }

  async function buscarClassificacaoFilme(id) {
    const url = `https://api.themoviedb.org/3/movie/${id}/release_dates?api_key=${apiKey}`;
    const response = await fetch(url);
    const data = await response.json();

    // Busca classificação brasileira (BR)
    const brRelease = data.results.find((r) => r.iso_3166_1 === "BR");
    if (brRelease) {
      const rating = brRelease.release_dates[0].certification || "—";
      return rating;
    }
    return "—";
  }

  async function buscarClassificacaoSerie(id) {
    const url = `https://api.themoviedb.org/3/tv/${id}/content_ratings?api_key=${apiKey}`;
    const response = await fetch(url);
    const data = await response.json();

    const brRating = data.results.find((r) => r.iso_3166_1 === "BR");
    return brRating ? brRating.rating || "—" : "—";
  }

  async function fetchTrailer(id, tipo) {
    try {
      const videoResponse = await fetch(
        `${
          tipo === "movie" ? apiUrlMovie : apiUrlTV
        }${id}/videos?api_key=${apiKey}`
      );
      const videoData = await videoResponse.json();

      const trailer = videoData.results.find(
        (v) => v.type === "Trailer" && v.site === "YouTube"
      );

      if (!trailer) return;

      // ⏳ Após 30s, troca a capa pelo iframe do trailer
      setTimeout(() => {
        const capaDiv = document.getElementById("assistir-obra-capa");
        if (!capaDiv) return;

        // Cria o contêiner que fará o "crop"
        const wrapper = document.createElement("div");
        wrapper.id = "div-preview-trailer";
        wrapper.style.width = "-webkit-fill-available";
        wrapper.style.height = "30vh";
        wrapper.style.borderRadius = "20px";
        wrapper.style.overflow = "hidden"; // ✂️ corta o excesso
        wrapper.style.position = "relative";
        wrapper.style.background = "#000"; // fundo preto de segurança
        wrapper.style.opacity = "0";
        wrapper.style.transition = "opacity 1.5s ease"; // 🎬 fade-in suave

        // Cria o iframe dentro do wrapper
        const iframe = document.createElement("iframe");
        iframe.src = `https://www.youtube.com/embed/${trailer.key}?autoplay=1&mute=1&controls=0&showinfo=0&modestbranding=1&rel=0`;
        iframe.allow = "autoplay; encrypted-media";
        iframe.allowFullscreen = true;

        // O segredo do "crop"
        iframe.style.width = "160%"; // aumenta propositalmente pra cortar bordas
        iframe.style.height = "120%";
        iframe.style.position = "absolute";
        iframe.style.top = "-10%";
        iframe.style.left = "-32%";
        iframe.style.border = "none";
        iframe.style.opacity = "0"; // começa invisível
        iframe.style.transition = "opacity 1.5s ease";

        wrapper.appendChild(iframe);

        // 🔹 Fade-out da capa antes da troca
        capaDiv.style.transition = "opacity 1.5s ease";
        capaDiv.style.opacity = "1";

        // Começa o fade
        capaDiv.style.opacity = "0";

        // Depois que o fade da capa termina, faz a troca
        setTimeout(() => {
          capaDiv.replaceWith(wrapper);
          // Força o repaint antes de ativar o fade-in
          requestAnimationFrame(() => {
            wrapper.style.opacity = "1";
            iframe.style.opacity = "1";
          });
        }, 100); // tempo igual ao fade-out da capa
      }, 30000); // executa após 30 segundos
    } catch (error) {
      console.error("Erro ao buscar trailer:", error);
    }
  }

  function setIframeSrc(id, tipo) {
    // Encontra o elemento que será substituído (pode ser a capa, o preview do trailer ou o player)
    let elementoParaSubstituir = document.getElementById("assistir-obra-capa");

    if (!elementoParaSubstituir) {
      elementoParaSubstituir = document.getElementById("div-preview-trailer");
    }

    if (!elementoParaSubstituir) {
      elementoParaSubstituir = document.getElementById("player");
    }

    if (!elementoParaSubstituir) return;

    const servidores = [
      {
        movie: `https://embed.warezcdn.link/filme/${id}`,
        tv: `https://embed.warezcdn.link/serie/${id}`,
      },
      {
        movie: `https://superflixapi.asia/filme/${id}`,
        tv: `https://superflixapi.asia/serie/${id}`,
      },
      {
        movie: `https://assistirseriesonline.icu/filme/${id}/`,
        tv: `https://assistirseriesonline.icu/embed/${id}/`,
      },
      {
        movie: `https://playerflixapi.com/filme/${id}/`,
        tv: `https://playerflixapi.com/serie/${id}/1/1`,
      },
    ];

    for (let i = 0; i < 4; i++) {
      const btn = document.getElementById(`assistir-servidor${i + 1}`);
      if (!btn) continue;

      // REMOVA estas linhas:
      // btn.replaceWith(btn.cloneNode(true));
      // const newBtn = document.getElementById(`assistir-servidor${i + 1}`);

      // Use o botão original:
      btn.onclick = () => {
        // Encontra o elemento novamente (pode ter mudado)
        let elementoAtual = document.getElementById("assistir-obra-capa");
        if (!elementoAtual)
          elementoAtual = document.getElementById("div-preview-trailer");
        if (!elementoAtual) elementoAtual = document.getElementById("player");
        if (!elementoAtual) return;

        // Cria o iframe
        const iframe = document.createElement("iframe");
        iframe.id = "player";
        iframe.src = servidores[i][tipo];
        iframe.classList.add("assistir-obra-player");
        iframe.allowFullscreen = true;
        iframe.scrolling = "no";
        iframe.sandbox = "allow-scripts allow-same-origin";
        iframe.frameBorder = "0";
        iframe.style.width = "100%";
        iframe.style.height = "30vh";
        iframe.style.borderRadius = "20px";

        // Substitui o elemento atual pelo iframe
        elementoAtual.replaceWith(iframe);

        // Atualiza aparência dos botões
        document
          .querySelectorAll(".assistir-botao-servidor")
          .forEach((b) => b.classList.remove("ativo"));
        btn.classList.add("ativo"); // Use btn, não newBtn
      };
    }
  }

  // Carrega conteúdo automaticamente
  buscarFilmeOuSerie();

  // Ler mais / Ler menos
  const btnLerMais = document.getElementById("btn-ler-mais");
  if (btnLerMais) {
    btnLerMais.addEventListener("click", function () {
      const descricao = document.getElementById("descricao");
      if (!descricao) return;
      if (descricao.classList.contains("expandido")) {
        descricao.classList.remove("expandido");
        this.innerText = "Ler mais";
      } else {
        descricao.classList.add("expandido");
        this.innerText = "Ler menos";
      }
    });
  }

  // Dropdown do botão assistir
  const assistirBtn = document.getElementById("assistirBtn");
  const dropdownMenu = document.getElementById("dropdownMenu");
  if (assistirBtn && dropdownMenu) {
    assistirBtn.addEventListener("click", () => {
      dropdownMenu.classList.toggle("active");
      assistirBtn.classList.toggle(
        "dropdown-active",
        dropdownMenu.classList.contains("active")
      );
    });
  }
}

function initPerfil() {
  const botaoSair = document.getElementById("perfil-botao-sair");

  if (botaoSair) {
    botaoSair.addEventListener("click", function () {
      if (confirm("Tem certeza que deseja sair?")) {
        // Faz logout
        fetch("components/logout.php")
          .then(() => {
            // Redireciona para início
            window.location.href = "inicio.php";
          })
          .catch((error) => {
            console.error("Erro ao fazer logout:", error);
            window.location.href = "inicio.php";
          });
      }
    });
  }
  // Usa jQuery para one-time event (executa apenas uma vez)
  $(document)
    .off("click", ".obra-link")
    .on("click", ".obra-link", function (e) {
      e.preventDefault();
      const link = e.currentTarget;
      const contentId = link.getAttribute("data-content-id");
      const tipo = link.getAttribute("data-tipo");

      const url = `paginas/assistir.php?obra_id=${contentId}&tipo=${tipo}`;

      if (typeof window.carregarPagina === "function") {
        window.carregarPagina(url, () => {
          if (typeof initAssistir === "function") initAssistir();
        });
      }

      const navbar = document.getElementById("navbar");
      if (navbar) navbar.classList.add("navbar-esconde");
    });
}
