const ANIME_DATABASE = {
  'chainsaw-man': {
    id: 'chainsaw-man',
    titleFirst: 'Chainsaw',
    titleSecond: 'Man',
    fullTitle: 'Chainsaw Man',
    rating: '8.8',
    type: 'TV',
    episodesCount: '2 Season (24 Episode)',
    genresTop: 'Action, Dark Fantasy, Supernatural',
    shortDesc: 'Denji adalah pemuda miskin yang bekerja sebagai pemburu iblis bersama Pochita, Iblis Gergaji Mesin. Setelah dikhianati dan dibunuh, Denji menyatu dengan Pochita dan bangkit sebagai Chainsaw Man!',
    fullSynopsis: 'Terlilit utang peninggalan ayahnya kepada yakuza, Denji bertahan hidup dengan memburu iblis bersama anjing iblisnya, Pochita. Ketika yakuza menjebaknya dalam serangan iblis, Pochita mengorbankan dirinya untuk menjadi jantung Denji, mengubahnya menjadi manusia gergaji mesin yang direkrut oleh Biro Keamanan Publik.',
    status: 'Ongoing',
    typeDetail: 'TV Series',
    duration: '24 min/ep',
    studio: 'MAPPA',
    release: '2022-10-12',
    genresFull: 'Action, Dark Fantasy, Gore, Supernatural, Shounen',
    bannerImg: 'images/chainsaw-banner.jpg',
    playerThumb: 'images/chainsaw-banner.jpg',
    posterImg: 'images/chainsaw-man.jpg',
    iconClass: 'fa-solid fa-bolt',
    seasons: [
      {
        id: 's1',
        name: 'Season 1',
        subtitle: 'Public Safety Arc',
        startEp: 1,
        endEp: 12,
        // Opsional: isi link embed YouTube/Drive per episode di sini jika ingin pakai online
        videoUrls: {}
      },
      {
        id: 's2',
        name: 'Season 2',
        subtitle: 'Reze & Bomb Girl Arc',
        startEp: 1,
        endEp: 12,
        videoUrls: {}
      }
    ]
  },
  'one-piece': {
    id: 'one-piece',
    titleFirst: 'One',
    titleSecond: 'Piece',
    fullTitle: 'One Piece',
    rating: '9.1',
    type: 'TV',
    episodesCount: '3 Saga / 1122 Episode',
    genresTop: 'Adventure, Action, Fantasy',
    shortDesc: 'Monkey D. Luffy, seorang pemuda yang bermimpi menjadi Raja Bajak Laut, memulai petualangannya bersama kru Topi Jerami untuk mencari harta legendaris One Piece di Grand Line!',
    fullSynopsis: 'Gol D. Roger dikenal sebagai "Raja Bajak Laut", makhluk terkuat dan paling terkenal yang pernah mengarungi Grand Line. Kata-kata terakhirnya sebelum dieksekusi memicu Era Bajak Laut Besar untuk memburu harta karun One Piece.',
    status: 'Ongoing',
    typeDetail: 'TV Series',
    duration: '24 min/ep',
    studio: 'Toei Animation',
    release: '1999-10-20',
    genresFull: 'Action, Adventure, Comedy, Drama, Fantasy, Shounen',
    bannerImg: 'images/hero-luffy.jpg',
    playerThumb: 'images/player-thumb.jpg',
    posterImg: 'images/one-piece.jpg',
    iconClass: 'fa-solid fa-skull-crossbones',
    seasons: [
      { id: 's1', name: 'Season 1 (East Blue)', subtitle: 'Awal Pelayaran', startEp: 1, endEp: 61, videoUrls: {} },
      { id: 's2', name: 'Season 20 (Wano)', subtitle: 'Negeri Wano', startEp: 890, endEp: 1085, videoUrls: {} },
      { id: 's3', name: 'Season 21 (Egghead)', subtitle: 'Pulau Masa Depan', startEp: 1086, endEp: 1122, videoUrls: {} }
    ]
  },
  'naruto': {
    id: 'naruto',
    titleFirst: 'Naruto',
    titleSecond: 'Shippuden',
    fullTitle: 'Naruto Shippuden',
    rating: '8.8',
    type: 'TV',
    episodesCount: '3 Bagian / 500 Episode',
    genresTop: 'Action, Adventure, Martial Arts',
    shortDesc: 'Setelah berlatih selama dua setengah tahun bersama Jiraiya, Naruto Uzumaki kembali ke Konohagakure untuk menyelamatkan sahabatnya Sasuke dan melindungi desa dari organisasi Akatsuki.',
    fullSynopsis: 'Naruto Uzumaki kembali ke Desa Konoha dengan tekad baru untuk membawa pulang Sasuke Uchiha dan menghadapi ancaman organisasi misterius Akatsuki yang mengincar seluruh Bijuu.',
    status: 'Completed',
    typeDetail: 'TV Series',
    duration: '23 min/ep',
    studio: 'Pierrot',
    release: '2007-02-15',
    genresFull: 'Action, Adventure, Fantasy, Shounen',
    bannerImg: 'images/naruto.jpg',
    playerThumb: 'images/naruto.jpg',
    posterImg: 'images/naruto.jpg',
    iconClass: 'fa-solid fa-fire-flame-curved',
    seasons: [
      { id: 's1', name: 'Season 1', subtitle: 'Penyelamatan Kazekage', startEp: 1, endEp: 32, videoUrls: {} },
      { id: 's2', name: 'Season 8', subtitle: 'Invasi Pain', startEp: 152, endEp: 175, videoUrls: {} },
      { id: 's3', name: 'Season 20', subtitle: 'Perang Dunia Shinobi', startEp: 459, endEp: 500, videoUrls: {} }
    ]
  },
  'aot': {
    id: 'aot',
    titleFirst: 'Attack on',
    titleSecond: 'Titan',
    fullTitle: 'Attack on Titan',
    rating: '9.0',
    type: 'TV',
    episodesCount: '4 Season (89 Episode)',
    genresTop: 'Action, Dark Fantasy, Drama',
    shortDesc: 'Umat manusia hidup di balik tembok raksasa untuk berlindung dari Titan pemakan manusia. Eren Yeager bersumpah memusnahkan seluruh Titan setelah tragedi menghancurkan kotanya.',
    fullSynopsis: 'Berabad-abad lalu, umat manusia hampir punah oleh makhluk raksasa bernama Titan. Setelah seratus tahun kedamaian, Tembok Maria dijebol oleh Titan Kolosal dan memicu perjuangan hidup dan mati.',
    status: 'Completed',
    typeDetail: 'TV Series',
    duration: '24 min/ep',
    studio: 'Wit Studio / MAPPA',
    release: '2013-04-07',
    genresFull: 'Action, Drama, Fantasy, Mystery',
    bannerImg: 'images/cta-bg.jpg',
    playerThumb: 'images/cta-bg.jpg',
    posterImg: 'images/aot.jpg',
    iconClass: 'fa-solid fa-shield-halved',
    seasons: [
      { id: 's1', name: 'Season 1', subtitle: 'Trost & Female Titan', startEp: 1, endEp: 25, videoUrls: {} },
      { id: 's2', name: 'Season 2', subtitle: 'Clash of the Titans', startEp: 1, endEp: 12, videoUrls: {} },
      { id: 's3', name: 'Season 3', subtitle: 'Return to Shiganshina', startEp: 1, endEp: 22, videoUrls: {} },
      { id: 's4', name: 'Season 4', subtitle: 'The Final Season', startEp: 1, endEp: 30, videoUrls: {} }
    ]
  },
  'demon-slayer': {
    id: 'demon-slayer',
    titleFirst: 'Demon',
    titleSecond: 'Slayer',
    fullTitle: 'Demon Slayer',
    rating: '8.9',
    type: 'TV',
    episodesCount: '4 Season (63 Episode)',
    genresTop: 'Action, Supernatural, Historical',
    shortDesc: 'Tanjiro Kamado bergabung dengan Korps Pembasmi Iblis demi menemukan obat untuk mengembalikan adiknya Nezuko menjadi manusia setelah keluarga mereka dibantai iblis.',
    fullSynopsis: 'Tanjiro Kamado memulai perjalanan berbahaya bersama adiknya Nezuko yang berubah menjadi iblis untuk memburu Muzan Kibutsuji.',
    status: 'Ongoing',
    typeDetail: 'TV Series',
    duration: '24 min/ep',
    studio: 'ufotable',
    release: '2019-04-06',
    genresFull: 'Action, Fantasy, Historical, Shounen',
    bannerImg: 'images/about-bg.jpg',
    playerThumb: 'images/about-bg.jpg',
    posterImg: 'images/demon-slayer.jpg',
    iconClass: 'fa-solid fa-khanda',
    seasons: [
      { id: 's1', name: 'Season 1', subtitle: 'Unwavering Resolve', startEp: 1, endEp: 26, videoUrls: {} },
      { id: 's2', name: 'Season 2', subtitle: 'Entertainment District', startEp: 1, endEp: 18, videoUrls: {} },
      { id: 's3', name: 'Season 3', subtitle: 'Swordsmith Village', startEp: 1, endEp: 11, videoUrls: {} },
      { id: 's4', name: 'Season 4', subtitle: 'Hashira Training', startEp: 1, endEp: 8, videoUrls: {} }
    ]
  },
  'jjk': {
    id: 'jjk',
    titleFirst: 'Jujutsu',
    titleSecond: 'Kaisen',
    fullTitle: 'Jujutsu Kaisen',
    rating: '8.9',
    type: 'TV',
    episodesCount: '2 Season (47 Episode)',
    genresTop: 'Action, Supernatural, School',
    shortDesc: 'Yuji Itadori menelan jari terkutuk milik Ryomen Sukuna demi menyelamatkan teman-temannya dan masuk ke SMA Jujutsu Tokyo untuk membasmi roh terkutuk.',
    fullSynopsis: 'Emosi negatif manusia melahirkan kutukan berbahaya. Yuji Itadori menjadi wadah bagi Raja Kutukan Sukuna dan berlatih di bawah bimbingan penyihir terkuat Satoru Gojo.',
    status: 'Ongoing',
    typeDetail: 'TV Series',
    duration: '24 min/ep',
    studio: 'MAPPA',
    release: '2020-10-03',
    genresFull: 'Action, Fantasy, Supernatural, Shounen',
    bannerImg: 'images/jjk.jpg',
    playerThumb: 'images/jjk.jpg',
    posterImg: 'images/jjk.jpg',
    iconClass: 'fa-solid fa-hand-sparkles',
    seasons: [
      { id: 's1', name: 'Season 1', subtitle: 'Kyoto Goodwill Event', startEp: 1, endEp: 24, videoUrls: {} },
      { id: 's2', name: 'Season 2', subtitle: 'Hidden Inventory & Shibuya', startEp: 1, endEp: 23, videoUrls: {} }
    ]
  },
  'spy-family': {
    id: 'spy-family',
    titleFirst: 'Spy x',
    titleSecond: 'Family',
    fullTitle: 'Spy x Family',
    rating: '8.7',
    type: 'TV',
    episodesCount: '2 Season (37 Episode)',
    genresTop: 'Action, Comedy, Slice of Life',
    shortDesc: 'Mata-mata ulung Twilight membentuk keluarga palsu demi menjalankan misi perdamaian dunia, tanpa menyadari bahwa putri angkatnya adalah telepati dan istrinya seorang pembunuh bayaran.',
    fullSynopsis: 'Agen rahasia Twilight harus menyusup ke sekolah elit Eden Academy dengan membentuk keluarga palsu bersama Yor Forger dan Anya Forger.',
    status: 'Ongoing',
    typeDetail: 'TV Series',
    duration: '24 min/ep',
    studio: 'Wit Studio / CloverWorks',
    release: '2022-04-09',
    genresFull: 'Action, Comedy, Slice of Life',
    bannerImg: 'images/spy-family.jpg',
    playerThumb: 'images/spy-family.jpg',
    posterImg: 'images/spy-family.jpg',
    iconClass: 'fa-solid fa-user-secret',
    seasons: [
      { id: 's1', name: 'Season 1', subtitle: 'Operation Strix', startEp: 1, endEp: 25, videoUrls: {} },
      { id: 's2', name: 'Season 2', subtitle: 'Cruise Adventure Arc', startEp: 1, endEp: 12, videoUrls: {} }
    ]
  }
};
const EXTRA_SCHEDULES = [
  { id: 'chainsaw-man', day: 'Rabu', time: '00:00 WIB', ep: 'Season 2 - Episode 12 (Terbaru)' },
  { id: 'one-piece', day: 'Minggu', time: '09:30 WIB', ep: 'Season 21 - Episode 1122' },
  { id: 'demon-slayer', day: 'Minggu', time: '21:15 WIB', ep: 'Season 4 - Episode 8' },
  { id: 'jjk', day: 'Kamis', time: '23:00 WIB', ep: 'Season 2 - Episode 23' },
  { id: 'naruto', day: 'Senin', time: '19:00 WIB', ep: 'Season 20 - Episode 500' },
  { id: 'spy-family', day: 'Sabtu', time: '20:00 WIB', ep: 'Season 2 - Episode 12' },
  { id: 'aot', day: 'Jumat', time: '21:00 WIB', ep: 'Season 4 - Episode 30 (Final)' }
];
// Mengubah link YouTube/Drive biasa menjadi format Embed otomatis
function convertToEmbedUrl(rawUrl) {
  const url = rawUrl.trim();
  const ytMatch = url.match(/(?:youtube\.com\/watch\?v=|youtu\.be\/|youtube\.com\/embed\/)([a-zA-Z0-9_-]{11})/);
  if (ytMatch) {
    return `https://www.youtube.com/embed/${ytMatch[1]}?autoplay=1`;
  }
  const driveMatch = url.match(/drive\.google\.com\/file\/d\/([^/]+)/);
  if (driveMatch) {
    return `https://drive.google.com/file/d/${driveMatch[1]}/preview`;
  }
  return url;
}
document.addEventListener('DOMContentLoaded', () => {
  const navbar = document.getElementById('navbar');
  const mobileToggle = document.getElementById('mobileToggle');
  const navMenu = document.getElementById('navMenu');
  const modalBackdrop = document.getElementById('modalBackdrop');
  const modalBody = document.getElementById('modalBody');
  const modalClose = document.getElementById('modalClose');
  const loginBtn = document.getElementById('loginBtn');
  const ctaRegisterBtn = document.getElementById('ctaRegisterBtn');
  window.addEventListener('scroll', () => {
    if (navbar && !document.body.classList.contains('detail-page-body') && !document.body.classList.contains('jadwal-page-body')) {
      navbar.classList.toggle('scrolled', window.scrollY > 24);
    }
  });
  if (mobileToggle && navMenu) {
    mobileToggle.addEventListener('click', () => {
      navMenu.classList.toggle('open');
      const icon = mobileToggle.querySelector('i');
      icon.classList.toggle('fa-bars');
      icon.classList.toggle('fa-xmark');
    });
  }
  const openModal = (html) => {
    if (!modalBackdrop || !modalBody) return;
    modalBody.innerHTML = html;
    modalBackdrop.classList.add('open');
    modalBackdrop.setAttribute('aria-hidden', 'false');
  };
  const closeModal = () => {
    if (!modalBackdrop) return;
    modalBackdrop.classList.remove('open');
    modalBackdrop.setAttribute('aria-hidden', 'true');
  };
  if (modalClose) modalClose.addEventListener('click', closeModal);
  if (modalBackdrop) {
    modalBackdrop.addEventListener('click', (e) => {
      if (e.target === modalBackdrop) closeModal();
    });
  }
  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') closeModal();
  });
  if (loginBtn) {
    loginBtn.addEventListener('click', () => {
      openModal(`
        <h3 class="modal-form-title" id="modalTitle">Masuk ke AniVerse</h3>
        <p class="modal-form-sub">Simpan daftar tontonan dan lanjutkan episode favoritmu dalam HD 1080p.</p>
        <form id="authForm">
          <div class="modal-input-group">
            <label for="emailInput">Email atau Username</label>
            <input type="text" id="emailInput" placeholder="nakama@aniverse.id" required />
          </div>
          <div class="modal-input-group">
            <label for="passInput">Kata Sandi</label>
            <input type="password" id="passInput" placeholder="••••••••" required />
          </div>
          <button type="submit" class="modal-submit-btn">Login Sekarang</button>
        </form>
      `);
      document.getElementById('authForm').addEventListener('submit', (ev) => {
        ev.preventDefault();
        closeModal();
      });
    });
  }
  if (ctaRegisterBtn) {
    ctaRegisterBtn.addEventListener('click', () => {
      openModal(`
        <h3 class="modal-form-title" id="modalTitle">Daftar Akun AniVerse</h3>
        <p class="modal-form-sub">Gratis akses ribuan judul anime tanpa batas di semua perangkat.</p>
        <form id="registerForm">
          <div class="modal-input-group">
            <label for="regName">Username</label>
            <input type="text" id="regName" placeholder="AnimeLover99" required />
          </div>
          <div class="modal-input-group">
            <label for="regEmail">Email</label>
            <input type="email" id="regEmail" placeholder="kamu@email.com" required />
          </div>
          <div class="modal-input-group">
            <label for="regPass">Buat Kata Sandi</label>
            <input type="password" id="regPass" placeholder="Minimal 8 karakter" required />
          </div>
          <button type="submit" class="modal-submit-btn">Buat Akun Gratis</button>
        </form>
      `);
      document.getElementById('registerForm').addEventListener('submit', (ev) => {
        ev.preventDefault();
        closeModal();
      });
    });
  }
  // Landing Page Search
  const searchForm = document.getElementById('searchForm');
  const searchInput = document.getElementById('searchInput');
  const animeCards = document.querySelectorAll('.anime-card');
  if (searchInput && animeCards.length > 0) {
    const filterCards = (val) => {
      const q = val.trim().toLowerCase();
      animeCards.forEach((card) => {
        const title = card.getAttribute('data-title').toLowerCase();
        card.style.display = title.includes(q) ? 'flex' : 'none';
      });
    };
    searchInput.addEventListener('input', (e) => filterCards(e.target.value));
    if (searchForm) {
      searchForm.addEventListener('submit', (e) => {
        e.preventDefault();
        filterCards(searchInput.value);
        document.getElementById('anime-populer')?.scrollIntoView({ behavior: 'smooth' });
      });
    }
  }
  const revealElements = document.querySelectorAll('.reveal');
  if (revealElements.length > 0) {
    const observer = new IntersectionObserver((entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          entry.target.classList.add('visible');
          observer.unobserve(entry.target);
        }
      });
    }, { threshold: 0.12 });
    revealElements.forEach((el) => observer.observe(el));
  }
  // =========================================================
  // ANIME DETAIL PAGE (HYBRID VIDEO PLAYER: MP4 + YOUTUBE/DRIVE)
  // =========================================================
  if (document.body.classList.contains('detail-page-body')) {
    const params = new URLSearchParams(window.location.search);
    const animeKey = params.get('anime') || 'chainsaw-man';
    const anime = ANIME_DATABASE[animeKey] || ANIME_DATABASE['chainsaw-man'];
    document.title = `${anime.fullTitle} — AniVerse Streaming`;
    document.getElementById('crumbTitle').textContent = anime.fullTitle;
    document.getElementById('detailMainTitle').innerHTML = `${anime.titleFirst} <span class="red-word">${anime.titleSecond}</span>`;
    document.getElementById('detailRating').textContent = anime.rating;
    document.getElementById('detailTypeBox').textContent = anime.type;
    document.getElementById('detailEpCount').textContent = anime.episodesCount;
    document.getElementById('detailGenresTop').textContent = anime.genresTop;
    document.getElementById('detailShortSynopsis').textContent = anime.shortDesc;
    document.getElementById('detailHeroBg').style.backgroundImage = `url('${anime.bannerImg}')`;
    document.getElementById('animeEmblem').innerHTML = `<i class="${anime.iconClass}"></i>`;
    // Specs
    document.getElementById('specAltTitle').textContent = anime.fullTitle;
    document.getElementById('specSeasonsCount').textContent = `${anime.seasons.length} Season`;
    const statusEl = document.getElementById('specStatus');
    statusEl.textContent = anime.status;
    statusEl.style.color = anime.status === 'Ongoing' ? '#22C55E' : '#38BDF8';
    document.getElementById('specType').textContent = anime.typeDetail;
    document.getElementById('specDuration').textContent = anime.duration;
    document.getElementById('specStudio').textContent = anime.studio;
    document.getElementById('specRelease').textContent = anime.release;
    document.getElementById('specGenre').textContent = anime.genresFull;
    document.getElementById('fullSynopsisText').textContent = anime.fullSynopsis;
    const synopsisToggleBtn = document.getElementById('synopsisToggleBtn');
    const fullSynopsisText = document.getElementById('fullSynopsisText');
    synopsisToggleBtn.addEventListener('click', () => {
      fullSynopsisText.classList.toggle('open');
      const icon = synopsisToggleBtn.querySelector('i');
      icon.classList.toggle('fa-chevron-down');
      icon.classList.toggle('fa-chevron-up');
    });
    // Hybrid Video Elements
    const videoEl = document.getElementById('animeVideoPlayer');
    const sourceEl = document.getElementById('animeVideoSource');
    const iframeEl = document.getElementById('animeIframePlayer');
    const fallbackOverlay = document.getElementById('videoFallbackOverlay');
    const expectedFilePathText = document.getElementById('expectedFilePathText');
    const nowPlayingLabel = document.getElementById('nowPlayingLabel');
    const playNowBtn = document.getElementById('playNowBtn');
    const localVideoFileInput = document.getElementById('localVideoFileInput');
    const toggleEmbedModalBtn = document.getElementById('toggleEmbedModalBtn');
    const fallbackEmbedBtn = document.getElementById('fallbackEmbedBtn');
    videoEl.poster = anime.playerThumb;
    // Jika file MP4 lokal belum ditaruh di folder videos/, tampilkan tombol pilih file / embed
    videoEl.addEventListener('error', () => {
      if (iframeEl.style.display === 'none') {
        fallbackOverlay.style.display = 'flex';
      }
    });
    sourceEl.addEventListener('error', () => {
      if (iframeEl.style.display === 'none') {
        fallbackOverlay.style.display = 'flex';
      }
    });
    let currentSeason = anime.seasons[0];
    let currentActiveEp = currentSeason.startEp;
    const loadEpisodeVideo = (autoPlay = false) => {
      const epLabel = `Sedang Diputar: ${currentSeason.name} • Episode ${currentActiveEp}`;
      nowPlayingLabel.textContent = epLabel;
      const customEmbed = currentSeason.videoUrls?.[currentActiveEp];
      if (customEmbed) {
        // Putar via Iframe (YouTube / Google Drive)
        videoEl.pause();
        videoEl.style.display = 'none';
        fallbackOverlay.style.display = 'none';
        iframeEl.style.display = 'block';
        iframeEl.src = convertToEmbedUrl(customEmbed);
      } else {
        // Putar via file MP4 lokal dari folder videos/
        iframeEl.src = '';
        iframeEl.style.display = 'none';
        videoEl.style.display = 'block';
        fallbackOverlay.style.display = 'none';
        const expectedPath = `videos/${anime.id}-${currentSeason.id}-ep${currentActiveEp}.mp4`;
        expectedFilePathText.innerHTML = `Letakkan file <code>${expectedPath}</code> ke folder <code>videos</code>, atau pilih langsung dari komputer / tempel link YouTube.`;
        sourceEl.src = expectedPath;
        videoEl.load();
        if (autoPlay) {
          videoEl.play().catch(() => {});
        }
      }
    };
    // Pilih File MP4 langsung dari komputer user
    localVideoFileInput.addEventListener('change', (e) => {
      const file = e.target.files?.[0];
      if (!file) return;
      const blobUrl = URL.createObjectURL(file);
      iframeEl.src = '';
      iframeEl.style.display = 'none';
      fallbackOverlay.style.display = 'none';
      videoEl.style.display = 'block';
      sourceEl.src = blobUrl;
      videoEl.load();
      videoEl.play();
      nowPlayingLabel.textContent = `Sedang Diputar (File Lokal): ${file.name}`;
    });
    // Modal Tempel Link YouTube / Google Drive
    const openEmbedUrlModal = () => {
      openModal(`
        <h3 class="modal-form-title" id="modalTitle">Masukkan Link Video</h3>
        <p class="modal-form-sub">Tempel link YouTube atau Google Drive untuk memutar <strong>${anime.fullTitle} (${currentSeason.name} - Ep ${currentActiveEp})</strong>.</p>
        <form id="embedUrlForm">
          <div class="modal-input-group">
            <label for="videoUrlInput">URL Video (YouTube / Google Drive / MP4 URL)</label>
            <input type="url" id="videoUrlInput" placeholder="https://www.youtube.com/watch?v=..." required />
          </div>
          <button type="submit" class="modal-submit-btn">Putar Video Sekarang</button>
        </form>
      `);
      document.getElementById('embedUrlForm').addEventListener('submit', (ev) => {
        ev.preventDefault();
        const urlVal = document.getElementById('videoUrlInput').value.trim();
        if (!urlVal) return;
        if (!currentSeason.videoUrls) currentSeason.videoUrls = {};
        currentSeason.videoUrls[currentActiveEp] = urlVal;
        closeModal();
        loadEpisodeVideo(true);
      });
    };
    toggleEmbedModalBtn.addEventListener('click', openEmbedUrlModal);
    fallbackEmbedBtn.addEventListener('click', openEmbedUrlModal);
    playNowBtn.addEventListener('click', () => {
      document.getElementById('playerSection').scrollIntoView({ behavior: 'smooth' });
      if (videoEl.style.display !== 'none') {
        videoEl.play().catch(() => {});
      }
    });
    // =====================================================
    // SEASON SELECTOR & URUTAN EPISODE TERPISAH PER SEASON
    // =====================================================
    const seasonSelectorRow = document.getElementById('seasonSelectorRow');
    const epRow = document.getElementById('episodePillsRow');
    const episodeBlockTitle = document.getElementById('episodeBlockTitle');
    const episodeSearchInput = document.getElementById('episodeSearchInput');
    const epScrollLeft = document.getElementById('epScrollLeft');
    const epScrollRight = document.getElementById('epScrollRight');
    const getSeasonEpisodes = (seasonObj) => {
      const list = [];
      for (let ep = seasonObj.startEp; ep <= seasonObj.endEp; ep++) {
        list.push(ep);
      }
      return list;
    };
    const renderSeasonTabs = () => {
      seasonSelectorRow.innerHTML = anime.seasons.map((s) => {
        const count = s.endEp - s.startEp + 1;
        return `
          <button type="button" class="season-tab-btn ${s.id === currentSeason.id ? 'active' : ''}" data-season-id="${s.id}">
            <span>${s.name}</span>
            <span class="season-ep-badge">${count} Eps</span>
          </button>
        `;
      }).join('');
      seasonSelectorRow.querySelectorAll('.season-tab-btn').forEach((btn) => {
        btn.addEventListener('click', () => {
          const sid = btn.getAttribute('data-season-id');
          const found = anime.seasons.find((item) => item.id === sid);
          if (!found) return;
          currentSeason = found;
          currentActiveEp = found.startEp;
          episodeSearchInput.value = '';
          renderSeasonTabs();
          renderSeasonEpisodes();
          loadEpisodeVideo(false);
        });
      });
    };
    const renderSeasonEpisodes = (filterKeyword = '') => {
      const kw = filterKeyword.trim();
      const seasonEps = getSeasonEpisodes(currentSeason);
      episodeBlockTitle.textContent = `Daftar Episode — ${currentSeason.name} (${currentSeason.subtitle})`;
      const filtered = kw
        ? seasonEps.filter((num) => String(num).includes(kw))
        : seasonEps;
      if (filtered.length === 0) {
        epRow.innerHTML = `<div style="color:#B0B0B0; font-size:0.84rem; padding:10px;">Episode "${kw}" tidak ditemukan di ${currentSeason.name} (tersedia Ep ${currentSeason.startEp} - ${currentSeason.endEp}).</div>`;
        return;
      }
      epRow.innerHTML = filtered.map((epNum) => `
        <button type="button" class="ep-pill-btn ${epNum === currentActiveEp ? 'active' : ''}" data-ep="${epNum}">
          <i class="fa-solid fa-play"></i>
          <span>
            Episode ${epNum}
            ${epNum === currentSeason.endEp ? '<span class="ep-pill-sub">Akhir Season</span>' : ''}
          </span>
        </button>
      `).join('');
      epRow.querySelectorAll('.ep-pill-btn').forEach((btn) => {
        btn.addEventListener('click', () => {
          currentActiveEp = Number(btn.getAttribute('data-ep'));
          epRow.querySelectorAll('.ep-pill-btn').forEach((b) => b.classList.remove('active'));
          btn.classList.add('active');
          loadEpisodeVideo(true);
        });
      });
    };
    renderSeasonTabs();
    renderSeasonEpisodes();
    loadEpisodeVideo(false);
    episodeSearchInput.addEventListener('input', (e) => {
      renderSeasonEpisodes(e.target.value);
    });
    epScrollLeft.addEventListener('click', () => {
      epRow.scrollBy({ left: -340, behavior: 'smooth' });
    });
    epScrollRight.addEventListener('click', () => {
      epRow.scrollBy({ left: 340, behavior: 'smooth' });
    });
    // =====================================================
    // KOLOM KOMENTAR PENONTON
    // =====================================================
    const storageKey = `aniverse_comments_${anime.id}`;
    const defaultComments = [
      {
        author: 'Denji_Pochita',
        time: '8 menit lalu',
        text: `Pemutar videonya mantap! Bisa langsung putar file MP4 lokal maupun link YouTube per episode.`,
        likes: 19,
        liked: false
      },
      {
        author: 'Roronoa_Zoro',
        time: '45 menit lalu',
        text: 'Kualitas 1080p di AniVerse bening banget dan tiap season sudah dipisah rapi.',
        likes: 14,
        liked: false
      }
    ];
    let commentsData = JSON.parse(localStorage.getItem(storageKey) || 'null') || defaultComments;
    const commentsList = document.getElementById('commentsList');
    const commentCount = document.getElementById('commentCount');
    const commentForm = document.getElementById('commentForm');
    const commentAuthorInput = document.getElementById('commentAuthorInput');
    const commentTextInput = document.getElementById('commentTextInput');
    const renderComments = () => {
      commentCount.textContent = commentsData.length;
      commentsList.innerHTML = commentsData.map((c, index) => {
        const initial = (c.author || 'A').charAt(0).toUpperCase();
        return `
          <div class="comment-card">
            <div class="comment-avatar">${initial}</div>
            <div class="comment-body">
              <div class="comment-meta">
                <span class="comment-author">${c.author}</span>
                <span class="comment-time">${c.time}</span>
              </div>
              <p class="comment-text">${c.text}</p>
              <button type="button" class="comment-like-btn ${c.liked ? 'liked' : ''}" data-idx="${index}">
                <i class="fa-${c.liked ? 'solid' : 'regular'} fa-heart"></i>
                <span>${c.likes} Suka</span>
              </button>
            </div>
          </div>
        `;
      }).join('');
      commentsList.querySelectorAll('.comment-like-btn').forEach((btn) => {
        btn.addEventListener('click', () => {
          const i = Number(btn.getAttribute('data-idx'));
          commentsData[i].liked = !commentsData[i].liked;
          commentsData[i].likes += commentsData[i].liked ? 1 : -1;
          localStorage.setItem(storageKey, JSON.stringify(commentsData));
          renderComments();
        });
      });
    };
    renderComments();
    commentForm.addEventListener('submit', (e) => {
      e.preventDefault();
      const authorName = commentAuthorInput.value.trim() || 'AnimeLover';
      const bodyText = commentTextInput.value.trim();
      if (!bodyText) return;
      commentsData.unshift({
        author: authorName,
        time: 'Baru saja',
        text: bodyText,
        likes: 1,
        liked: true
      });
      localStorage.setItem(storageKey, JSON.stringify(commentsData));
      commentTextInput.value = '';
      renderComments();
    });
    // =====================================================
    // ANIME REKOMENDASI SIDEBAR
    // =====================================================
    const recommendList = document.getElementById('recommendList');
    const otherAnimes = Object.values(ANIME_DATABASE).filter((item) => item.id !== anime.id);
    if (recommendList) {
      recommendList.innerHTML = otherAnimes.map((rec) => `
        <a href="detail.html?anime=${rec.id}" class="rec-item">
          <img src="${rec.posterImg}" alt="${rec.fullTitle}" class="rec-thumb" />
          <div class="rec-info">
            <h4>${rec.fullTitle}</h4>
            <div class="rec-meta">
              <span><i class="fa-solid fa-star"></i> ${rec.rating}</span>
              <span class="rec-tv">${rec.seasons.length} Season</span>
            </div>
          </div>
        </a>
      `).join('');
    }
    const showToast = (msg) => {
      const toast = document.getElementById('toastMsg');
      toast.textContent = msg;
      toast.classList.add('show');
      setTimeout(() => toast.classList.remove('show'), 2600);
    };
    const bookmarkBtn = document.getElementById('bookmarkBtn');
    bookmarkBtn.addEventListener('click', () => {
      bookmarkBtn.classList.toggle('active-bookmarked');
      const added = bookmarkBtn.classList.contains('active-bookmarked');
      bookmarkBtn.innerHTML = added
        ? '<i class="fa-solid fa-bookmark" style="color:#E50914;"></i><span>Tersimpan di Daftar</span>'
        : '<i class="fa-regular fa-bookmark"></i><span>Tambah ke Daftar</span>';
      showToast(added ? `${anime.fullTitle} ditambahkan ke Daftar Tontonan!` : `${anime.fullTitle} dihapus dari Daftar.`);
    });
    document.getElementById('shareBtn').addEventListener('click', () => {
      navigator.clipboard?.writeText(window.location.href);
      showToast(`Tautan streaming ${anime.fullTitle} disalin!`);
    });
    document.querySelectorAll('.subtab').forEach((tab) => {
      tab.addEventListener('click', () => {
        document.querySelectorAll('.subtab').forEach((t) => t.classList.remove('active'));
        tab.classList.add('active');
        const targetId = tab.getAttribute('data-target');
        document.getElementById(targetId)?.scrollIntoView({ behavior: 'smooth' });
      });
    });
    const detailSearchForm = document.getElementById('detailSearchForm');
    const detailSearchInput = document.getElementById('detailSearchInput');
    detailSearchForm?.addEventListener('submit', (e) => {
      e.preventDefault();
      const q = detailSearchInput.value.trim().toLowerCase();
      const match = Object.values(ANIME_DATABASE).find((a) => a.fullTitle.toLowerCase().includes(q));
      if (match) {
        window.location.href = `detail.html?anime=${match.id}`;
      } else {
        showToast('Judul anime tidak ditemukan di katalog.');
      }
    });
  }
  // =========================================================
  // HALAMAN JADWAL TAYANG MINGGUAN (jadwal.html)
  // =========================================================
  if (document.body.classList.contains('jadwal-page-body')) {
    const scheduleGrid = document.getElementById('scheduleGrid');
    const dayTabs = document.querySelectorAll('.day-tab');
    const renderSchedule = (selectedDay = 'Semua') => {
      const items = selectedDay === 'Semua'
        ? EXTRA_SCHEDULES
        : EXTRA_SCHEDULES.filter((item) => item.day === selectedDay);
      scheduleGrid.innerHTML = items.map((item) => {
        const anime = ANIME_DATABASE[item.id];
        return `
          <div class="schedule-card">
            <img src="${anime.posterImg}" alt="${anime.fullTitle}" class="schedule-poster" />
            <div class="schedule-info">
              <div>
                <div class="schedule-day-row">
                  <span class="schedule-day-tag">${item.day}</span>
                  <span class="schedule-time"><i class="fa-regular fa-clock"></i> ${item.time}</span>
                </div>
                <h3 class="schedule-title">${anime.fullTitle}</h3>
                <p class="schedule-ep">${item.ep} &bull; &#9733; ${anime.rating}</p>
              </div>
              <a href="detail.html?anime=${anime.id}" class="schedule-watch-link">
                <i class="fa-solid fa-play"></i> Tonton Sekarang
              </a>
            </div>
          </div>
        `;
      }).join('');
    };
    renderSchedule();
    dayTabs.forEach((tab) => {
      tab.addEventListener('click', () => {
        dayTabs.forEach((t) => t.classList.remove('active'));
        tab.classList.add('active');
        renderSchedule(tab.getAttribute('data-day'));
      });
    });
  }
});