const ANIME_DATABASE = {
  'chainsaw-man': {
    id: 'chainsaw-man', titleFirst: 'Chainsaw', titleSecond: 'Man', fullTitle: 'Chainsaw Man',
    rating: '8.8', type: 'TV', year: '2022', episodesCount: '24 Episode',
    genresTop: 'Action, Dark Fantasy, Supernatural',
    shortDesc: 'Denji adalah pemuda miskin yang bekerja sebagai pemburu iblis bersama Pochita, Iblis Gergaji Mesin. Setelah dikhianati, Denji menyatu dengan Pochita dan bangkit sebagai Chainsaw Man!',
    status: 'Ongoing', studio: 'MAPPA', release: '2022-10-12',
    bannerImg: 'images/chainsaw-banner.jpg', posterImg: 'images/chainsaw-man.jpg', iconClass: 'fa-solid fa-bolt',
    seasons: [
      { id: 's1', name: 'Season 1', subtitle: 'Public Safety Arc', startEp: 1, endEp: 12 },
      { id: 's2', name: 'Season 2', subtitle: 'Bomb Girl Arc', startEp: 1, endEp: 12 }
    ]
  },
  'one-piece': {
    id: 'one-piece', titleFirst: 'One', titleSecond: 'Piece', fullTitle: 'One Piece',
    rating: '9.1', type: 'TV', year: '1999', episodesCount: '1122 Episode',
    genresTop: 'Adventure, Action, Fantasy',
    shortDesc: 'Monkey D. Luffy bermimpi menjadi Raja Bajak Laut dan berlayar bersama kru Topi Jerami mencari harta legendaris One Piece di Grand Line!',
    status: 'Ongoing', studio: 'Toei Animation', release: '1999-10-20',
    bannerImg: 'images/hero-luffy.jpg', posterImg: 'images/one-piece.jpg', iconClass: 'fa-solid fa-skull-crossbones',
    seasons: [
      { id: 's1', name: 'Season 1 (East Blue)', subtitle: 'Awal Pelayaran', startEp: 1, endEp: 24 },
      { id: 's2', name: 'Season 20 (Wano)', subtitle: 'Negeri Wano', startEp: 890, endEp: 910 },
      { id: 's3', name: 'Season 21 (Egghead)', subtitle: 'Pulau Masa Depan', startEp: 1086, endEp: 1122 }
    ]
  },
  'naruto': {
    id: 'naruto', titleFirst: 'Naruto', titleSecond: 'Shippuden', fullTitle: 'Naruto Shippuden',
    rating: '8.8', type: 'TV', year: '2007', episodesCount: '500 Episode',
    genresTop: 'Action, Adventure, Martial Arts',
    shortDesc: 'Naruto Uzumaki kembali ke Konohagakure setelah berlatih bersama Jiraiya untuk menyelamatkan Sasuke dan menghadapi organisasi Akatsuki.',
    status: 'Completed', studio: 'Pierrot', release: '2007-02-15',
    bannerImg: 'images/naruto.jpg', posterImg: 'images/naruto.jpg', iconClass: 'fa-solid fa-fire-flame-curved',
    seasons: [
      { id: 's1', name: 'Season 1', subtitle: 'Penyelamatan Kazekage', startEp: 1, endEp: 32 },
      { id: 's2', name: 'Season 8', subtitle: 'Invasi Pain', startEp: 152, endEp: 175 }
    ]
  },
  'jjk': {
    id: 'jjk', titleFirst: 'Jujutsu', titleSecond: 'Kaisen', fullTitle: 'Jujutsu Kaisen',
    rating: '8.9', type: 'TV', year: '2020', episodesCount: '47 Episode',
    genresTop: 'Action, Supernatural, School',
    shortDesc: 'Yuji Itadori menelan jari terkutuk milik Ryomen Sukuna demi menyelamatkan teman-temannya dan masuk ke SMA Jujutsu Tokyo.',
    status: 'Ongoing', studio: 'MAPPA', release: '2020-10-03',
    bannerImg: 'images/jjk.jpg', posterImg: 'images/jjk.jpg', iconClass: 'fa-solid fa-hand-sparkles',
    seasons: [
      { id: 's1', name: 'Season 1', subtitle: 'Kyoto Goodwill Event', startEp: 1, endEp: 24 },
      { id: 's2', name: 'Season 2', subtitle: 'Shibuya Incident', startEp: 1, endEp: 23 }
    ]
  },
  'demon-slayer': {
    id: 'demon-slayer', titleFirst: 'Demon', titleSecond: 'Slayer', fullTitle: 'Demon Slayer',
    rating: '8.9', type: 'TV', year: '2019', episodesCount: '63 Episode',
    genresTop: 'Action, Supernatural, Historical',
    shortDesc: 'Tanjiro Kamado bergabung dengan Korps Pembasmi Iblis demi menemukan obat untuk mengembalikan adiknya Nezuko menjadi manusia.',
    status: 'Ongoing', studio: 'ufotable', release: '2019-04-06',
    bannerImg: 'images/about-bg.jpg', posterImg: 'images/demon-slayer.jpg', iconClass: 'fa-solid fa-khanda',
    seasons: [
      { id: 's1', name: 'Season 1', subtitle: 'Unwavering Resolve', startEp: 1, endEp: 26 },
      { id: 's2', name: 'Season 2', subtitle: 'Entertainment District', startEp: 1, endEp: 18 }
    ]
  },
  'aot': {
    id: 'aot', titleFirst: 'Attack on', titleSecond: 'Titan', fullTitle: 'Attack on Titan',
    rating: '9.0', type: 'TV', year: '2013', episodesCount: '89 Episode',
    genresTop: 'Action, Dark Fantasy, Drama',
    shortDesc: 'Umat manusia berlindung di balik tembok raksasa dari serangan Titan. Eren Yeager bersumpah memusnahkan seluruh Titan.',
    status: 'Completed', studio: 'Wit Studio / MAPPA', release: '2013-04-07',
    bannerImg: 'images/cta-bg.jpg', posterImg: 'images/aot.jpg', iconClass: 'fa-solid fa-shield-halved',
    seasons: [
      { id: 's1', name: 'Season 1', subtitle: 'Fall of Shiganshina', startEp: 1, endEp: 25 },
      { id: 's4', name: 'Season 4', subtitle: 'The Final Season', startEp: 1, endEp: 30 }
    ]
  },
  'spy-family': {
    id: 'spy-family', titleFirst: 'Spy x', titleSecond: 'Family', fullTitle: 'Spy x Family',
    rating: '8.7', type: 'TV', year: '2022', episodesCount: '37 Episode',
    genresTop: 'Action, Comedy, Slice of Life',
    shortDesc: 'Mata-mata Twilight membentuk keluarga palsu bersama pembunuh bayaran Yor dan telepati Anya demi misi perdamaian dunia.',
    status: 'Ongoing', studio: 'Wit Studio / CloverWorks', release: '2022-04-09',
    bannerImg: 'images/spy-family.jpg', posterImg: 'images/spy-family.jpg', iconClass: 'fa-solid fa-user-secret',
    seasons: [
      { id: 's1', name: 'Season 1', subtitle: 'Operation Strix', startEp: 1, endEp: 25 },
      { id: 's2', name: 'Season 2', subtitle: 'Cruise Adventure', startEp: 1, endEp: 12 }
    ]
  }
};
const EXTRA_SCHEDULES = [
  { id: 'chainsaw-man', day: 'Rabu', time: '00:00 WIB', ep: 'Season 2 - Episode 12' },
  { id: 'one-piece', day: 'Minggu', time: '09:30 WIB', ep: 'Season 21 - Episode 1122' },
  { id: 'demon-slayer', day: 'Minggu', time: '21:15 WIB', ep: 'Season 2 - Episode 18' },
  { id: 'jjk', day: 'Kamis', time: '23:00 WIB', ep: 'Season 2 - Episode 23' },
  { id: 'naruto', day: 'Senin', time: '19:00 WIB', ep: 'Season 1 - Episode 32' },
  { id: 'spy-family', day: 'Sabtu', time: '20:00 WIB', ep: 'Season 2 - Episode 12' },
  { id: 'aot', day: 'Jumat', time: '21:00 WIB', ep: 'Season 4 - Episode 30' }
];
// Video demo publik legal sebagai cadangan jika file MP4 lokal belum ada di folder videos/
const LEGAL_DEMO_VIDEOS = [
  'https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/BigBuckBunny.mp4',
  'https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/Sintel.mp4',
  'https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/TearsOfSteel.mp4'
];
function getEpisodeTitle(animeId, seasonId, epNum) {
  const customTitles = {
    'chainsaw-man': { 1: 'Dog & Chainsaw', 2: 'Arrival in Tokyo', 3: 'Meowy’s Whereabouts', 4: 'Rescue', 5: 'Gun Devil' },
    'one-piece': { 1: 'I’m Luffy! The Man Who’s Gonna Be King of the Pirates!', 2: 'Enter the Great Swordsman!', 3: 'Morgan versus Luffy!' },
    'jjk': { 1: 'Ryomen Sukuna', 2: 'For Myself', 3: 'Girl of Steel' }
  };
  return customTitles[animeId]?.[epNum] || `Petualangan Babak ${epNum}`;
}
// =========================================================
// SISTEM AKUN & PENYIMPANAN PER PENGGUNA (localStorage DEMO)
// =========================================================
const AuthStore = {
  USERS_KEY: 'aniverse_users_db',
  SESSION_KEY: 'aniverse_active_session',
  hashPass(str) {
    let h = 0;
    for (let i = 0; i < str.length; i++) {
      h = ((h << 5) - h) + str.charCodeAt(i);
      h |= 0;
    }
    return 'demo_hash_' + Math.abs(h).toString(16);
  },
  getUsers() {
    return JSON.parse(localStorage.getItem(this.USERS_KEY) || '[]');
  },
  saveUsers(users) {
    localStorage.setItem(this.USERS_KEY, JSON.stringify(users));
  },
  getCurrentUser() {
    const sessionId = localStorage.getItem(this.SESSION_KEY);
    if (!sessionId) return null;
    return this.getUsers().find((u) => u.id === sessionId) || null;
  },
  register({ username, email, password }) {
    const users = this.getUsers();
    if (users.some((u) => u.email.toLowerCase() === email.toLowerCase())) {
      return { ok: false, message: 'Email sudah terdaftar. Silakan gunakan email lain atau Login.' };
    }
    if (users.some((u) => u.username.toLowerCase() === username.toLowerCase())) {
      return { ok: false, message: 'Username sudah digunakan.' };
    }
    const newUser = {
      id: 'usr_' + Date.now(),
      username: username.trim(),
      email: email.trim(),
      passwordHash: this.hashPass(password),
      avatar: 'images/chainsaw-man.jpg',
      joinedAt: new Date().toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' })
    };
    users.push(newUser);
    this.saveUsers(users);
    localStorage.setItem(this.SESSION_KEY, newUser.id);
    return { ok: true, user: newUser };
  },
  login(identifier, password) {
    const idLower = identifier.trim().toLowerCase();
    const hashed = this.hashPass(password);
    const user = this.getUsers().find(
      (u) => (u.email.toLowerCase() === idLower || u.username.toLowerCase() === idLower) && u.passwordHash === hashed
    );
    if (!user) {
      return { ok: false, message: 'Email/Username atau password salah.' };
    }
    localStorage.setItem(this.SESSION_KEY, user.id);
    return { ok: true, user };
  },
  logout() {
    localStorage.removeItem(this.SESSION_KEY);
  },
  updateProfile(userId, updates) {
    const users = this.getUsers();
    const idx = users.findIndex((u) => u.id === userId);
    if (idx === -1) return { ok: false, message: 'Akun tidak ditemukan.' };
    if (updates.username) users[idx].username = updates.username.trim();
    if (updates.email) users[idx].email = updates.email.trim();
    if (updates.avatar) users[idx].avatar = updates.avatar.trim();
    if (updates.newPassword) users[idx].passwordHash = this.hashPass(updates.newPassword);
    this.saveUsers(users);
    return { ok: true, user: users[idx] };
  },
  getUserData(userId) {
    const key = `aniverse_user_data_${userId}`;
    return JSON.parse(localStorage.getItem(key) || '{"favorites":[],"continueWatching":{},"history":[]}');
  },
  saveUserData(userId, data) {
    localStorage.setItem(`aniverse_user_data_${userId}`, JSON.stringify(data));
  },
  toggleFavorite(userId, animeId) {
    const data = this.getUserData(userId);
    const exists = data.favorites.includes(animeId);
    if (exists) {
      data.favorites = data.favorites.filter((id) => id !== animeId);
    } else {
      data.favorites.unshift(animeId);
    }
    this.saveUserData(userId, data);
    return !exists;
  },
  recordProgress(userId, animeId, seasonId, epNum, currentTime, duration) {
    if (!userId) return;
    const data = this.getUserData(userId);
    const pct = duration > 0 ? Math.min(100, Math.round((currentTime / duration) * 100)) : 5;
    data.continueWatching[animeId] = {
      animeId,
      seasonId,
      epNum,
      currentTime: Math.floor(currentTime),
      progressPct: pct,
      updatedAt: new Date().toLocaleString('id-ID')
    };
    this.saveUserData(userId, data);
  },
  recordHistory(userId, animeId, seasonId, epNum) {
    if (!userId) return;
    const data = this.getUserData(userId);
    data.history = data.history.filter((h) => !(h.animeId === animeId && h.seasonId === seasonId && h.epNum === epNum));
    data.history.unshift({
      animeId,
      seasonId,
      epNum,
      watchedAt: new Date().toLocaleString('id-ID', { day: '2-digit', month: 'short', year: 'numeric', hour: '2-digit', minute: '2-digit' })
    });
    if (data.history.length > 40) data.history.length = 40;
    this.saveUserData(userId, data);
  }
};
function showToast(msg) {
  const el = document.getElementById('toastMsg');
  if (!el) return;
  el.textContent = msg;
  el.classList.add('show');
  setTimeout(() => el.classList.remove('show'), 2600);
}
function formatTime(sec) {
  if (!isFinite(sec) || sec < 0) return '00:00';
  const m = Math.floor(sec / 60);
  const s = Math.floor(sec % 60);
  return `${String(m).padStart(2, '0')}:${String(s).padStart(2, '0')}`;
}
function createAnimeCardHtml(anime) {
  return `
    <a href="detail.html?anime=${anime.id}" class="anime-card" data-title="${anime.fullTitle}">
      <div class="poster-wrap">
        <img src="${anime.posterImg}" alt="${anime.fullTitle}" loading="lazy" />
        <div class="poster-overlay"><span class="poster-logo-badge">${anime.fullTitle}</span></div>
        <span class="card-play-hover"><i class="fa-solid fa-play"></i></span>
      </div>
      <div class="anime-card-info">
        <h3 class="anime-title">${anime.fullTitle}</h3>
        <div class="anime-meta">
          <span class="rating"><i class="fa-solid fa-star"></i> ${anime.rating}</span>
          <span class="type-badge">${anime.seasons.length} Season</span>
        </div>
      </div>
    </a>
  `;
}
document.addEventListener('DOMContentLoaded', () => {
  const currentUser = AuthStore.getCurrentUser();
  // 1. SINKRONISASI NAVBAR (GUEST VS LOGGED IN) & ACTIVE LINK
  const guestAuthButtons = document.getElementById('guestAuthButtons');
  const userProfileNav = document.getElementById('userProfileNav');
  const navUserAvatar = document.getElementById('navUserAvatar');
  const navUserName = document.getElementById('navUserName');
  if (currentUser) {
    if (guestAuthButtons) guestAuthButtons.style.display = 'none';
    if (userProfileNav) userProfileNav.style.display = 'inline-flex';
    if (navUserAvatar) navUserAvatar.src = currentUser.avatar || 'images/chainsaw-man.jpg';
    if (navUserName) navUserName.textContent = currentUser.username;
  } else {
    if (guestAuthButtons) guestAuthButtons.style.display = 'inline-flex';
    if (userProfileNav) userProfileNav.style.display = 'none';
  }
  // Sinkronisasi link Watch di navbar dengan anime terakhir yang dibuka/ditonton
  const lastWatched = JSON.parse(localStorage.getItem('aniverse_last_watched') || 'null');
  document.querySelectorAll('.nav-watch-dynamic').forEach((link) => {
    if (lastWatched && ANIME_DATABASE[lastWatched.animeId]) {
      link.href = `watch.html?anime=${lastWatched.animeId}&season=${lastWatched.seasonId}&ep=${lastWatched.ep}`;
    } else {
      const firstId = Object.keys(ANIME_DATABASE)[0];
      link.href = `watch.html?anime=${firstId}&season=s1&ep=1`;
    }
  });
  // Render Dropdown Pilihan Anime pada menu Watch
  const watchDropdownWrap = document.getElementById('watchDropdownWrap');
  const watchDropdownBtn = document.getElementById('watchDropdownBtn');
  const watchAnimeDropdownMenu = document.getElementById('watchAnimeDropdownMenu');
  if (watchAnimeDropdownMenu) {
    const itemsHtml = Object.values(ANIME_DATABASE).map((a) => `
      <a href="watch.html?anime=${a.id}&season=s1&ep=1" class="nav-dd-link">
        <img src="${a.posterImg}" alt="${a.fullTitle}" class="nav-dd-thumb" />
        <div class="nav-dd-info">
          <div class="nav-dd-title">${a.fullTitle}</div>
          <div class="nav-dd-meta">
            <span><i class="fa-solid fa-star"></i> ${a.rating}</span>
            <span>&bull;</span>
            <span>${a.seasons.length} Season</span>
          </div>
        </div>
      </a>
    `).join('');
    watchAnimeDropdownMenu.innerHTML = `<div class="nav-dd-header">Pilih Anime untuk Ditonton</div>${itemsHtml}`;
  }
  if (watchDropdownBtn && watchDropdownWrap) {
    watchDropdownBtn.addEventListener('click', (e) => {
      e.stopPropagation();
      const isOpen = watchDropdownWrap.classList.toggle('open');
      watchDropdownBtn.setAttribute('aria-expanded', String(isOpen));
    });
    document.addEventListener('click', (e) => {
      if (!watchDropdownWrap.contains(e.target)) {
        watchDropdownWrap.classList.remove('open');
        watchDropdownBtn.setAttribute('aria-expanded', 'false');
      }
    });
  }
  // Highlight active nav item
  const bodyCls = document.body.classList;
  document.querySelectorAll('.nav-link[data-nav]').forEach((link) => {
    const key = link.getAttribute('data-nav');
    if ((bodyCls.contains('home-page-body') && key === 'home') ||
        (bodyCls.contains('anime-list-page-body') && key === 'explore') ||
        (bodyCls.contains('jadwal-page-body') && key === 'jadwal')) {
      link.classList.add('active');
    }
  });
  // Mobile Menu Toggle
  const mobileToggle = document.getElementById('mobileToggle');
  const navMenu = document.getElementById('navMenu');
  if (mobileToggle && navMenu) {
    mobileToggle.addEventListener('click', () => {
      navMenu.classList.toggle('open');
      const ic = mobileToggle.querySelector('i');
      ic?.classList.toggle('fa-bars');
      ic?.classList.toggle('fa-xmark');
    });
  }
  // Global Search Bar
  const globalSearchForm = document.getElementById('globalSearchForm');
  const globalSearchInput = document.getElementById('globalSearchInput');
  if (globalSearchForm && globalSearchInput) {
    globalSearchForm.addEventListener('submit', (e) => {
      e.preventDefault();
      const q = globalSearchInput.value.trim();
      if (!q) return;
      window.location.href = `anime.html?q=${encodeURIComponent(q)}`;
    });
  }
  // =========================================================
  // 2. HOME PAGE (index.html)
  // =========================================================
  if (bodyCls.contains('home-page-body')) {
    const homePopularGrid = document.getElementById('homePopularGrid');
    if (homePopularGrid) {
      homePopularGrid.innerHTML = Object.values(ANIME_DATABASE).slice(0, 6).map(createAnimeCardHtml).join('');
    }
  }
  // =========================================================
  // 3. EXPLORE / SEMUA ANIME (anime.html)
  // =========================================================
  if (bodyCls.contains('anime-list-page-body')) {
    const allAnimeGrid = document.getElementById('allAnimeGrid');
    const totalAnimeCount = document.getElementById('totalAnimeCount');
    const params = new URLSearchParams(window.location.search);
    let selectedStatus = 'Semua';
    let queryStr = (params.get('q') || '').toLowerCase();
    if (globalSearchInput && queryStr) globalSearchInput.value = params.get('q');
    const renderExplore = () => {
      const list = Object.values(ANIME_DATABASE).filter((a) => {
        const okStatus = selectedStatus === 'Semua' || a.status === selectedStatus;
        const okQuery = !queryStr || a.fullTitle.toLowerCase().includes(queryStr) || a.genresTop.toLowerCase().includes(queryStr);
        return okStatus && okQuery;
      });
      if (totalAnimeCount) totalAnimeCount.textContent = list.length;
      allAnimeGrid.innerHTML = list.length
        ? list.map(createAnimeCardHtml).join('')
        : '<p style="grid-column:1/-1;color:#B0B0BC;padding:24px 0;">Anime tidak ditemukan.</p>';
    };
    renderExplore();
    document.querySelectorAll('#statusFilterTabs .day-tab').forEach((tab) => {
      tab.addEventListener('click', () => {
        document.querySelectorAll('#statusFilterTabs .day-tab').forEach((t) => t.classList.remove('active'));
        tab.classList.add('active');
        selectedStatus = tab.getAttribute('data-status');
        renderExplore();
      });
    });
  }
  // =========================================================
  // 4. DETAIL ANIME PAGE (detail.html)
  // =========================================================
  if (bodyCls.contains('detail-page-body')) {
    const params = new URLSearchParams(window.location.search);
    const savedLast = JSON.parse(localStorage.getItem('aniverse_last_watched') || 'null');
    const animeKey = params.get('anime') || savedLast?.animeId || Object.keys(ANIME_DATABASE)[0];
    const anime = ANIME_DATABASE[animeKey] || ANIME_DATABASE[Object.keys(ANIME_DATABASE)[0]];
    document.title = `${anime.fullTitle} — Detail Anime | AniVerse`;
    document.getElementById('crumbTitle').textContent = anime.fullTitle;
    document.getElementById('detailMainTitle').innerHTML = `${anime.titleFirst} <span class="red-word">${anime.titleSecond}</span>`;
    document.getElementById('detailRating').textContent = anime.rating;
    document.getElementById('detailTypeBox').textContent = anime.type;
    document.getElementById('detailEpCount').textContent = `${anime.seasons.length} Season (${anime.episodesCount})`;
    document.getElementById('detailGenresTop').textContent = anime.genresTop;
    document.getElementById('detailShortSynopsis').textContent = anime.shortDesc;
    document.getElementById('detailHeroBg').style.backgroundImage = `url('${anime.bannerImg}')`;
    document.getElementById('animeEmblem').innerHTML = `<i class="${anime.iconClass}"></i>`;
    document.getElementById('specAltTitle').textContent = anime.fullTitle;
    document.getElementById('specStatus').textContent = anime.status;
    document.getElementById('specStudio').textContent = anime.studio;
    document.getElementById('specRelease').textContent = anime.release;
    document.getElementById('specGenre').textContent = anime.genresTop;
    let activeSeason = anime.seasons[0];
    const watchNowLink = document.getElementById('detailWatchNowLink');
    watchNowLink.href = `watch.html?anime=${anime.id}&season=${activeSeason.id}&ep=${activeSeason.startEp}`;
    // Favorite Button on Detail
    const favBtn = document.getElementById('detailFavoriteBtn');
    const authModal = document.getElementById('authRequiredModal');
    const updateDetailFavUI = () => {
      if (!currentUser) return;
      const isFav = AuthStore.getUserData(currentUser.id).favorites.includes(anime.id);
      favBtn.classList.toggle('active-bookmarked', isFav);
      favBtn.innerHTML = isFav
        ? '<i class="fa-solid fa-heart" style="color:#E50914;"></i><span>Tersimpan di Favorit</span>'
        : '<i class="fa-regular fa-heart"></i><span>Tambah Favorit</span>';
    };
    updateDetailFavUI();
    favBtn.addEventListener('click', () => {
      if (!currentUser) {
        const ret = encodeURIComponent(window.location.href);
        document.getElementById('dialogLoginBtn').href = `login.html?redirect=${ret}`;
        document.getElementById('dialogRegisterBtn').href = `register.html?redirect=${ret}`;
        authModal.classList.add('open');
        return;
      }
      const added = AuthStore.toggleFavorite(currentUser.id, anime.id);
      updateDetailFavUI();
      showToast(added ? `${anime.fullTitle} ditambahkan ke Favorit!` : `${anime.fullTitle} dihapus dari Favorit.`);
    });
    document.getElementById('closeAuthReqModal')?.addEventListener('click', () => authModal.classList.remove('open'));
    const seasonTabs = document.getElementById('detailSeasonTabs');
    const epGrid = document.getElementById('detailEpisodeCardsGrid');
    const renderDetailEpisodes = () => {
      seasonTabs.innerHTML = anime.seasons.map((s) => `
        <button type="button" class="season-tab-btn ${s.id === activeSeason.id ? 'active' : ''}" data-sid="${s.id}">
          <span>${s.name}</span>
          <span class="season-ep-badge">${s.endEp - s.startEp + 1} Eps</span>
        </button>
      `).join('');
      seasonTabs.querySelectorAll('.season-tab-btn').forEach((btn) => {
        btn.addEventListener('click', () => {
          activeSeason = anime.seasons.find((s) => s.id === btn.getAttribute('data-sid')) || anime.seasons[0];
          renderDetailEpisodes();
        });
      });
      const cards = [];
      for (let ep = activeSeason.startEp; ep <= activeSeason.endEp; ep++) {
        const epTitle = getEpisodeTitle(anime.id, activeSeason.id, ep);
        cards.push(`
          <a href="watch.html?anime=${anime.id}&season=${activeSeason.id}&ep=${ep}" class="ep-link-card">
            <span class="ep-link-num">${ep}</span>
            <div class="ep-link-text">
              <div class="ep-link-title">Episode ${ep}</div>
              <div class="ep-link-sub">${epTitle}</div>
            </div>
          </a>
        `);
      }
      epGrid.innerHTML = cards.join('');
    };
    renderDetailEpisodes();
    const recGrid = document.getElementById('detailRecommendGrid');
    recGrid.innerHTML = Object.values(ANIME_DATABASE).filter((a) => a.id !== anime.id).slice(0, 4).map((rec) => `
      <a href="detail.html?anime=${rec.id}" class="rec-poster-card">
        <img src="${rec.posterImg}" alt="${rec.fullTitle}" />
        <div class="rec-card-details">
          <h4>${rec.fullTitle}</h4>
          <div class="rec-card-meta"><span><i class="fa-solid fa-star"></i> ${rec.rating}</span><span>${rec.episodesCount}</span></div>
          <div class="rec-card-genre">${rec.genresTop}</div>
        </div>
      </a>
    `).join('');
  }
  // =========================================================
  // 5. HALAMAN WATCH / STREAMING (watch.html)
  // =========================================================
  if (bodyCls.contains('watch-page-body')) {
    const params = new URLSearchParams(window.location.search);
    const savedLast = JSON.parse(localStorage.getItem('aniverse_last_watched') || 'null');
    const animeKey = params.get('anime') || savedLast?.animeId || Object.keys(ANIME_DATABASE)[0];
    const anime = ANIME_DATABASE[animeKey] || ANIME_DATABASE[Object.keys(ANIME_DATABASE)[0]];
    let currentSeason = anime.seasons.find((s) => s.id === params.get('season')) || anime.seasons[0];
    let currentEp = Number(params.get('ep')) || currentSeason.startEp;
    if (currentEp < currentSeason.startEp || currentEp > currentSeason.endEp) {
      currentEp = currentSeason.startEp;
    }
    // Elements
    const videoEl = document.getElementById('watchVideoElement');
    const centerPlayBtn = document.getElementById('vpCenterPlayBtn');
    const playPauseBtn = document.getElementById('vpPlayPauseBtn');
    const progressWrap = document.getElementById('vpProgressWrap');
    const progressFill = document.getElementById('vpProgressFill');
    const timeDisplay = document.getElementById('vpTimeDisplay');
    const muteBtn = document.getElementById('vpMuteBtn');
    const volumeSlider = document.getElementById('vpVolumeSlider');
    const fullscreenBtn = document.getElementById('vpFullscreenBtn');
    const videoContainer = document.getElementById('customVideoContainer');
    const subOverlay = document.getElementById('vpSubtitleOverlay');
    const sourceBadge = document.getElementById('videoSourceModeBadge');
    let activeSubLang = 'id';
    let usingDemoFallback = false;
    // Populate Anime Info
    document.getElementById('watchInfoPoster').src = anime.posterImg;
    document.getElementById('watchAnimeTitle').textContent = anime.fullTitle;
    document.getElementById('watchAnimeRating').textContent = anime.rating;
    document.getElementById('watchAnimeYear').textContent = anime.year;
    document.getElementById('watchAnimeStatus').textContent = anime.status;
    document.getElementById('watchAnimeGenres').textContent = anime.genresTop;
    document.getElementById('watchAnimeSynopsis').textContent = anime.shortDesc;
    document.getElementById('watchDetailCrumb').textContent = anime.fullTitle;
    document.getElementById('watchDetailCrumb').href = `detail.html?anime=${anime.id}`;
    document.getElementById('watchBackDetailBtn').href = `detail.html?anime=${anime.id}`;
    videoEl.poster = anime.bannerImg;
    // Favorite Button on Watch Page
    const watchFavBtn = document.getElementById('watchFavoriteBtn');
    const authModal = document.getElementById('authRequiredModal');
    const updateWatchFavUI = () => {
      if (!currentUser) return;
      const isFav = AuthStore.getUserData(currentUser.id).favorites.includes(anime.id);
      watchFavBtn.classList.toggle('active-fav', isFav);
      watchFavBtn.innerHTML = isFav
        ? '<i class="fa-solid fa-heart" style="color:#E50914;"></i><span>Difavoritkan</span>'
        : '<i class="fa-regular fa-heart"></i><span>Tambah Favorit</span>';
    };
    updateWatchFavUI();
    watchFavBtn.addEventListener('click', () => {
      if (!currentUser) {
        const currentWatchUrl = encodeURIComponent(window.location.href);
        document.getElementById('dialogLoginBtn').href = `login.html?redirect=${currentWatchUrl}`;
        document.getElementById('dialogRegisterBtn').href = `register.html?redirect=${currentWatchUrl}`;
        authModal.classList.add('open');
        return;
      }
      const added = AuthStore.toggleFavorite(currentUser.id, anime.id);
      updateWatchFavUI();
      showToast(added ? `${anime.fullTitle} ditambahkan ke Favorit!` : `${anime.fullTitle} dihapus dari Favorit.`);
    });
    document.getElementById('closeAuthReqModal')?.addEventListener('click', () => authModal.classList.remove('open'));
    authModal?.addEventListener('click', (e) => { if (e.target === authModal) authModal.classList.remove('open'); });
    // Load Episode into Player
    const loadWatchEpisode = (autoPlay = true) => {
      const epTitle = getEpisodeTitle(anime.id, currentSeason.id, currentEp);
      document.title = `Nonton ${anime.fullTitle} ${currentSeason.name} Ep ${currentEp} — AniVerse`;
      document.getElementById('watchEpCrumb').textContent = `${currentSeason.name} - Episode ${currentEp}`;
      document.getElementById('playerEpIndicator').textContent = `${anime.fullTitle} • ${currentSeason.name} • Episode ${currentEp} — ${epTitle}`;
      document.getElementById('watchSeasonTitle').textContent = `Daftar Episode — ${currentSeason.name} (${currentSeason.subtitle})`;
      // Update URL cleanly without page reload
      const newUrl = `watch.html?anime=${anime.id}&season=${currentSeason.id}&ep=${currentEp}`;
      window.history.replaceState({}, '', newUrl);
      localStorage.setItem('aniverse_last_watched', JSON.stringify({ animeId: anime.id, seasonId: currentSeason.id, ep: currentEp }));
      document.querySelectorAll('.nav-watch-dynamic').forEach((l) => { l.href = newUrl; });
      // Record Watch History & Initial Progress if Logged In
      if (currentUser) {
        AuthStore.recordHistory(currentUser.id, anime.id, currentSeason.id, currentEp);
        AuthStore.recordProgress(currentUser.id, anime.id, currentSeason.id, currentEp, 5, 100);
      }
      // Attempt local file first, fallback to legal public demo video on error
      usingDemoFallback = false;
      const localPath = `videos/${anime.id}/${currentSeason.id}/ep${currentEp}.mp4`;
      sourceBadge.innerHTML = `<i class="fa-solid fa-folder-open"></i> Sumber Lokal: ${localPath}`;
      videoEl.src = localPath;
      videoEl.load();
      if (autoPlay) {
        videoEl.play().catch(() => {});
      }
      renderWatchEpisodes();
    };
    videoEl.addEventListener('error', () => {
      if (!usingDemoFallback) {
        usingDemoFallback = true;
        const demoUrl = LEGAL_DEMO_VIDEOS[(currentEp - 1) % LEGAL_DEMO_VIDEOS.length];
        sourceBadge.innerHTML = `<i class="fa-solid fa-circle-info"></i> Video Demo Legal (Letakkan MP4 lokal di videos/${anime.id}/${currentSeason.id}/ep${currentEp}.mp4)`;
        videoEl.src = demoUrl;
        videoEl.load();
        videoEl.play().catch(() => {});
      }
    });
    // Play/Pause Sync
    const syncPlayState = () => {
      const paused = videoEl.paused;
      centerPlayBtn.classList.toggle('hidden', !paused);
      playPauseBtn.innerHTML = paused ? '<i class="fa-solid fa-play"></i>' : '<i class="fa-solid fa-pause"></i>';
    };
    const togglePlay = () => {
      if (videoEl.paused) videoEl.play().catch(() => {});
      else videoEl.pause();
    };
    centerPlayBtn.addEventListener('click', togglePlay);
    playPauseBtn.addEventListener('click', togglePlay);
    videoEl.addEventListener('click', togglePlay);
    videoEl.addEventListener('play', syncPlayState);
    videoEl.addEventListener('pause', syncPlayState);
    // Progress Bar & Subtitle Overlay
    let lastSavedSec = 0;
    videoEl.addEventListener('timeupdate', () => {
      const cur = videoEl.currentTime || 0;
      const dur = videoEl.duration || 0;
      const pct = dur > 0 ? (cur / dur) * 100 : 0;
      progressFill.style.width = `${pct}%`;
      timeDisplay.textContent = `${formatTime(cur)} / ${formatTime(dur)}`;
      // Live demo subtitle text
      if (activeSubLang === 'off' || videoEl.paused) {
        subOverlay.style.display = 'none';
      } else {
        subOverlay.style.display = 'block';
        subOverlay.textContent = activeSubLang === 'id'
          ? `[Sub ID] ${anime.fullTitle} — ${currentSeason.name} Episode ${currentEp} (${formatTime(cur)})`
          : `[Sub EN] ${anime.fullTitle} — ${currentSeason.name} Episode ${currentEp} (${formatTime(cur)})`;
      }
      if (currentUser && Math.abs(cur - lastSavedSec) >= 5) {
        lastSavedSec = cur;
        AuthStore.recordProgress(currentUser.id, anime.id, currentSeason.id, currentEp, cur, dur);
      }
    });
    progressWrap.addEventListener('click', (e) => {
      const rect = progressWrap.getBoundingClientRect();
      const pos = Math.max(0, Math.min(1, (e.clientX - rect.left) / rect.width));
      if (videoEl.duration) videoEl.currentTime = pos * videoEl.duration;
    });
    // Volume & Fullscreen
    volumeSlider.addEventListener('input', (e) => {
      videoEl.volume = Number(e.target.value);
      videoEl.muted = videoEl.volume === 0;
      muteBtn.innerHTML = videoEl.muted ? '<i class="fa-solid fa-volume-xmark"></i>' : '<i class="fa-solid fa-volume-high"></i>';
    });
    muteBtn.addEventListener('click', () => {
      videoEl.muted = !videoEl.muted;
      muteBtn.innerHTML = videoEl.muted ? '<i class="fa-solid fa-volume-xmark"></i>' : '<i class="fa-solid fa-volume-high"></i>';
    });
    fullscreenBtn.addEventListener('click', () => {
      if (!document.fullscreenElement) videoContainer.requestFullscreen?.().catch(() => {});
      else document.exitFullscreen?.();
    });
    // Quality & Subtitle Menus
    const subBtn = document.getElementById('vpSubBtn');
    const subMenu = document.getElementById('vpSubMenu');
    const qualBtn = document.getElementById('vpQualityBtn');
    const qualMenu = document.getElementById('vpQualityMenu');
    subBtn.addEventListener('click', (e) => { e.stopPropagation(); subMenu.classList.toggle('open'); qualMenu.classList.remove('open'); });
    qualBtn.addEventListener('click', (e) => { e.stopPropagation(); qualMenu.classList.toggle('open'); subMenu.classList.remove('open'); });
    document.addEventListener('click', () => { subMenu.classList.remove('open'); qualMenu.classList.remove('open'); });
    subMenu.querySelectorAll('.vp-menu-item').forEach((item) => {
      item.addEventListener('click', () => {
        subMenu.querySelectorAll('.vp-menu-item').forEach((i) => i.classList.remove('active'));
        item.classList.add('active');
        activeSubLang = item.getAttribute('data-sub');
        document.getElementById('vpSubLabel').textContent = `Sub: ${activeSubLang.toUpperCase()}`;
        showToast(`Subtitle: ${item.textContent}`);
      });
    });
    qualMenu.querySelectorAll('.vp-menu-item').forEach((item) => {
      item.addEventListener('click', () => {
        qualMenu.querySelectorAll('.vp-menu-item').forEach((i) => i.classList.remove('active'));
        item.classList.add('active');
        const q = item.getAttribute('data-quality');
        document.getElementById('vpQualityLabel').textContent = q;
        showToast(`Kualitas video diatur ke ${q}`);
      });
    });
    // Prev / Next Episode Navigation
    const goPrevEp = () => {
      if (currentEp > currentSeason.startEp) {
        currentEp--;
        loadWatchEpisode(true);
      } else {
        showToast('Ini adalah episode pertama di season ini.');
      }
    };
    const goNextEp = () => {
      if (currentEp < currentSeason.endEp) {
        currentEp++;
        loadWatchEpisode(true);
      } else {
        showToast('Ini adalah episode terakhir di season ini.');
      }
    };
    document.getElementById('vpPrevEpBtn').addEventListener('click', goPrevEp);
    document.getElementById('vpNextEpBtn').addEventListener('click', goNextEp);
    document.getElementById('listPrevEpBtn').addEventListener('click', goPrevEp);
    document.getElementById('listNextEpBtn').addEventListener('click', goNextEp);
    // Render Season Tabs & Episode Thumbnail Cards
    const seasonTabsEl = document.getElementById('watchSeasonTabs');
    const epGridEl = document.getElementById('watchEpisodeGrid');
    function renderWatchEpisodes() {
      seasonTabsEl.innerHTML = anime.seasons.map((s) => `
        <button type="button" class="season-tab-btn ${s.id === currentSeason.id ? 'active' : ''}" data-sid="${s.id}">
          <span>${s.name}</span>
          <span class="season-ep-badge">${s.endEp - s.startEp + 1} Eps</span>
        </button>
      `).join('');
      seasonTabsEl.querySelectorAll('.season-tab-btn').forEach((btn) => {
        btn.addEventListener('click', () => {
          currentSeason = anime.seasons.find((s) => s.id === btn.getAttribute('data-sid')) || anime.seasons[0];
          currentEp = currentSeason.startEp;
          loadWatchEpisode(true);
        });
      });
      const cardsHtml = [];
      for (let ep = currentSeason.startEp; ep <= currentSeason.endEp; ep++) {
        const isCurrent = ep === currentEp;
        const epTitle = getEpisodeTitle(anime.id, currentSeason.id, ep);
        cardsHtml.push(`
          <button type="button" class="watch-ep-card ${isCurrent ? 'active' : ''}" data-ep="${ep}">
            <div class="watch-ep-thumb-wrap">
              <img src="${anime.bannerImg}" alt="Ep ${ep}" />
              <span class="watch-ep-badge">${isCurrent ? 'PLAYING' : 'EP ' + ep}</span>
            </div>
            <div class="watch-ep-info">
              <div class="watch-ep-num">Episode ${ep}</div>
              <div class="watch-ep-name">${epTitle}</div>
            </div>
          </button>
        `);
      }
      epGridEl.innerHTML = cardsHtml.join('');
      epGridEl.querySelectorAll('.watch-ep-card').forEach((card) => {
        card.addEventListener('click', () => {
          currentEp = Number(card.getAttribute('data-ep'));
          loadWatchEpisode(true);
          videoContainer.scrollIntoView({ behavior: 'smooth', block: 'center' });
        });
      });
    }
    // Sidebar Rekomendasi
    const recGrid = document.getElementById('watchRecommendGrid');
    recGrid.innerHTML = Object.values(ANIME_DATABASE).filter((a) => a.id !== anime.id).map((rec) => `
      <a href="detail.html?anime=${rec.id}" class="rec-poster-card">
        <img src="${rec.posterImg}" alt="${rec.fullTitle}" />
        <div class="rec-card-details">
          <h4>${rec.fullTitle}</h4>
          <div class="rec-card-meta"><span><i class="fa-solid fa-star"></i> ${rec.rating}</span><span>&bull;</span><span>${rec.episodesCount}</span></div>
          <div class="rec-card-genre">${rec.genresTop}</div>
        </div>
      </a>
    `).join('');
    loadWatchEpisode(false);
  }
  // =========================================================
  // 6. LOGIN PAGE (login.html)
  // =========================================================
  if (bodyCls.contains('login-page-body')) {
    const params = new URLSearchParams(window.location.search);
    const redirectUrl = params.get('redirect');
    if (redirectUrl) {
      document.getElementById('goToRegisterLink').href = `register.html?redirect=${encodeURIComponent(redirectUrl)}`;
      document.getElementById('topRegisterRedirect').href = `register.html?redirect=${encodeURIComponent(redirectUrl)}`;
    }
    const loginForm = document.getElementById('loginPageForm');
    const loginAlert = document.getElementById('loginAlert');
    loginForm.addEventListener('submit', (e) => {
      e.preventDefault();
      const idVal = document.getElementById('loginIdentifier').value;
      const passVal = document.getElementById('loginPassword').value;
      const res = AuthStore.login(idVal, passVal);
      if (!res.ok) {
        loginAlert.className = 'auth-alert error';
        loginAlert.textContent = res.message;
        return;
      }
      window.location.href = redirectUrl || 'profile.html';
    });
    document.getElementById('forgotPasswordBtn').addEventListener('click', () => {
      loginAlert.className = 'auth-alert success';
      loginAlert.textContent = 'Demo Frontend: Silakan buat akun baru di halaman Register atau gunakan akun yang sudah tersimpan di browser ini.';
    });
  }
  // =========================================================
  // 7. REGISTER PAGE (register.html)
  // =========================================================
  if (bodyCls.contains('register-page-body')) {
    const params = new URLSearchParams(window.location.search);
    const redirectUrl = params.get('redirect');
    if (redirectUrl) {
      document.getElementById('goToLoginLink').href = `login.html?redirect=${encodeURIComponent(redirectUrl)}`;
      document.getElementById('topLoginRedirect').href = `login.html?redirect=${encodeURIComponent(redirectUrl)}`;
    }
    const regForm = document.getElementById('registerPageForm');
    const regAlert = document.getElementById('registerAlert');
    regForm.addEventListener('submit', (e) => {
      e.preventDefault();
      const username = document.getElementById('regUsername').value;
      const email = document.getElementById('regEmail').value;
      const password = document.getElementById('regPassword').value;
      const confirmPass = document.getElementById('regConfirmPassword').value;
      if (password !== confirmPass) {
        regAlert.className = 'auth-alert error';
        regAlert.textContent = 'Konfirmasi password tidak cocok.';
        return;
      }
      const res = AuthStore.register({ username, email, password });
      if (!res.ok) {
        regAlert.className = 'auth-alert error';
        regAlert.textContent = res.message;
        return;
      }
      // Arahkan ke halaman profil & bawa parameter returnTo jika berasal dari halaman nonton
      const target = redirectUrl
        ? `profile.html?welcome=1&returnTo=${encodeURIComponent(redirectUrl)}`
        : 'profile.html?welcome=1';
      window.location.href = target;
    });
  }
  // =========================================================
  // 8. PROFILE PAGE (profile.html — TERPROTEKSI)
  // =========================================================
  if (bodyCls.contains('profile-page-body')) {
    if (!currentUser) {
      window.location.href = 'login.html?redirect=profile.html';
      return;
    }
    const params = new URLSearchParams(window.location.search);
    const returnTo = params.get('returnTo');
    if (returnTo) {
      const banner = document.getElementById('returnWatchBanner');
      banner.style.display = 'flex';
      document.getElementById('returnWatchBtn').href = returnTo;
    }
    if (params.get('welcome') === '1') {
      showToast(`Selamat datang di AniVerse, ${currentUser.username}!`);
    }
    // Populate Header
    document.getElementById('profileAvatarImg').src = currentUser.avatar || 'images/chainsaw-man.jpg';
    document.getElementById('profileUsernameDisplay').textContent = currentUser.username;
    document.getElementById('profileEmailDisplay').textContent = currentUser.email;
    document.getElementById('profileJoinedDisplay').textContent = `Bergabung sejak ${currentUser.joinedAt}`;
    // Tabs switching
    const switchProfileTab = (panelId) => {
      document.querySelectorAll('.profile-tab-btn').forEach((b) => b.classList.toggle('active', b.getAttribute('data-ptab') === panelId));
      document.querySelectorAll('.profile-panel').forEach((p) => p.classList.toggle('active', p.id === panelId));
    };
    document.querySelectorAll('.profile-tab-btn').forEach((btn) => {
      btn.addEventListener('click', () => switchProfileTab(btn.getAttribute('data-ptab')));
    });
    document.getElementById('openEditProfileTabBtn').addEventListener('click', () => switchProfileTab('settingsPanel'));
    const doLogout = () => {
      AuthStore.logout();
      window.location.href = 'index.html';
    };
    document.getElementById('headerLogoutBtn').addEventListener('click', doLogout);
    document.getElementById('settingsLogoutBtn').addEventListener('click', doLogout);
    // Render User Private Data (Watchlist, Continue Watching, History)
    const renderUserLists = () => {
      const uData = AuthStore.getUserData(currentUser.id);
      // 1. My Watchlist
      document.getElementById('favCountBadge').textContent = uData.favorites.length;
      const wlGrid = document.getElementById('profileWatchlistGrid');
      if (uData.favorites.length === 0) {
        wlGrid.innerHTML = '<p style="color:#B0B0BC;grid-column:1/-1;">Belum ada anime favorit. Klik tombol Favorit di halaman Detail atau Watch untuk menambahkannya.</p>';
      } else {
        wlGrid.innerHTML = uData.favorites.map((id) => {
          const a = ANIME_DATABASE[id];
          if (!a) return '';
          return `
            <div class="watchlist-card">
              <img src="${a.posterImg}" alt="${a.fullTitle}" />
              <div class="watchlist-card-body">
                <div>
                  <h3 class="anime-title">${a.fullTitle}</h3>
                  <div class="rating"><i class="fa-solid fa-star"></i> ${a.rating} &bull; ${a.status}</div>
                </div>
                <div class="watchlist-actions">
                  <a href="watch.html?anime=${a.id}&season=s1&ep=1" class="btn-watch-now" style="flex:1;padding:7px 10px;font-size:0.75rem;">Tonton</a>
                  <button type="button" class="btn-remove-fav" data-remove-fav="${a.id}" title="Hapus"><i class="fa-solid fa-trash"></i></button>
                </div>
              </div>
            </div>
          `;
        }).join('');
        wlGrid.querySelectorAll('[data-remove-fav]').forEach((btn) => {
          btn.addEventListener('click', () => {
            AuthStore.toggleFavorite(currentUser.id, btn.getAttribute('data-remove-fav'));
            renderUserLists();
            showToast('Dihapus dari daftar favorit.');
          });
        });
      }
      // 2. Continue Watching
      const contEntries = Object.values(uData.continueWatching || {});
      document.getElementById('contCountBadge').textContent = contEntries.length;
      const contGrid = document.getElementById('profileContinueGrid');
      if (contEntries.length === 0) {
        contGrid.innerHTML = '<p style="color:#B0B0BC;grid-column:1/-1;">Belum ada progress tontonan. Mulai tonton episode anime untuk melacak progress otomatis.</p>';
      } else {
        contGrid.innerHTML = contEntries.map((item) => {
          const a = ANIME_DATABASE[item.animeId];
          if (!a) return '';
          const sObj = a.seasons.find((s) => s.id === item.seasonId) || a.seasons[0];
          return `
            <div class="continue-card">
              <img src="${a.posterImg}" alt="${a.fullTitle}" />
              <div class="continue-body">
                <div>
                  <h3 class="anime-title">${a.fullTitle}</h3>
                  <p style="font-size:0.76rem;color:#B0B0BC;">${sObj.name} &bull; Episode ${item.epNum}</p>
                  <div class="mini-progress-bar"><div class="mini-progress-fill" style="width:${item.progressPct || 15}%"></div></div>
                </div>
                <a href="watch.html?anime=${a.id}&season=${item.seasonId}&ep=${item.epNum}" class="btn-watch-now" style="padding:7px 12px;font-size:0.75rem;width:fit-content;">
                  <i class="fa-solid fa-play"></i> Lanjutkan Menonton
                </a>
              </div>
            </div>
          `;
        }).join('');
      }
      // 3. Watch History
      document.getElementById('histCountBadge').textContent = uData.history.length;
      const histList = document.getElementById('profileHistoryList');
      if (uData.history.length === 0) {
        histList.innerHTML = '<p style="color:#B0B0BC;">Riwayat tontonan masih kosong.</p>';
      } else {
        histList.innerHTML = uData.history.map((h) => {
          const a = ANIME_DATABASE[h.animeId];
          if (!a) return '';
          const sObj = a.seasons.find((s) => s.id === h.seasonId) || a.seasons[0];
          return `
            <div class="history-row">
              <div>
                <strong style="font-size:0.88rem;">${a.fullTitle}</strong>
                <span style="font-size:0.78rem;color:#B0B0BC;margin-left:8px;">${sObj.name} — Episode ${h.epNum}</span>
              </div>
              <div style="display:flex;align-items:center;gap:12px;">
                <span style="font-size:0.74rem;color:#6E6E7A;">${h.watchedAt}</span>
                <a href="watch.html?anime=${a.id}&season=${h.seasonId}&ep=${h.epNum}" class="btn-detail-outline" style="padding:6px 12px;font-size:0.75rem;">Tonton</a>
              </div>
            </div>
          `;
        }).join('');
      }
    };
    renderUserLists();
    document.getElementById('clearHistoryBtn').addEventListener('click', () => {
      const d = AuthStore.getUserData(currentUser.id);
      d.history = [];
      AuthStore.saveUserData(currentUser.id, d);
      renderUserLists();
      showToast('Riwayat tontonan dibersihkan.');
    });
    // 4. Account Settings
    const presetAvatars = ['images/chainsaw-man.jpg', 'images/one-piece.jpg', 'images/naruto.jpg', 'images/jjk.jpg', 'images/demon-slayer.jpg', 'images/spy-family.jpg'];
    const presetsRow = document.getElementById('avatarPresetsRow');
    const setAvatarUrl = document.getElementById('setAvatarUrl');
    document.getElementById('setUsername').value = currentUser.username;
    document.getElementById('setEmail').value = currentUser.email;
    setAvatarUrl.value = currentUser.avatar;
    presetsRow.innerHTML = presetAvatars.map((img) => `
      <button type="button" class="avatar-preset-btn ${img === currentUser.avatar ? 'selected' : ''}" data-avatar="${img}">
        <img src="${img}" alt="Avatar Preset" />
      </button>
    `).join('');
    presetsRow.querySelectorAll('.avatar-preset-btn').forEach((btn) => {
      btn.addEventListener('click', () => {
        presetsRow.querySelectorAll('.avatar-preset-btn').forEach((b) => b.classList.remove('selected'));
        btn.classList.add('selected');
        setAvatarUrl.value = btn.getAttribute('data-avatar');
      });
    });
    document.getElementById('accountSettingsForm').addEventListener('submit', (e) => {
      e.preventDefault();
      const res = AuthStore.updateProfile(currentUser.id, {
        username: document.getElementById('setUsername').value,
        email: document.getElementById('setEmail').value,
        avatar: setAvatarUrl.value,
        newPassword: document.getElementById('setNewPassword').value
      });
      const alertBox = document.getElementById('settingsAlert');
      if (res.ok) {
        alertBox.className = 'auth-alert success';
        alertBox.textContent = 'Profil dan pengaturan akun berhasil diperbarui!';
        document.getElementById('profileUsernameDisplay').textContent = res.user.username;
        document.getElementById('profileEmailDisplay').textContent = res.user.email;
        document.getElementById('profileAvatarImg').src = res.user.avatar;
        if (navUserAvatar) navUserAvatar.src = res.user.avatar;
        if (navUserName) navUserName.textContent = res.user.username;
      }
    });
  }
  // =========================================================
  // 9. JADWAL PAGE (jadwal.html)
  // =========================================================
  if (bodyCls.contains('jadwal-page-body')) {
    const scheduleGrid = document.getElementById('scheduleGrid');
    const renderSchedule = (day = 'Semua') => {
      const items = day === 'Semua' ? EXTRA_SCHEDULES : EXTRA_SCHEDULES.filter((i) => i.day === day);
      scheduleGrid.innerHTML = items.map((item) => {
        const a = ANIME_DATABASE[item.id];
        return `
          <div class="schedule-card">
            <img src="${a.posterImg}" alt="${a.fullTitle}" class="schedule-poster" />
            <div class="schedule-info">
              <div>
                <div class="schedule-day-row">
                  <span class="schedule-day-tag">${item.day}</span>
                  <span class="schedule-time"><i class="fa-regular fa-clock"></i> ${item.time}</span>
                </div>
                <h3 class="schedule-title">${a.fullTitle}</h3>
                <p class="schedule-ep">${item.ep} &bull; &#9733; ${a.rating}</p>
              </div>
              <a href="watch.html?anime=${a.id}&season=s1&ep=1" class="schedule-watch-link"><i class="fa-solid fa-play"></i> Tonton Sekarang</a>
            </div>
          </div>
        `;
      }).join('');
    };
    renderSchedule();
    document.querySelectorAll('#dayTabs .day-tab').forEach((tab) => {
      tab.addEventListener('click', () => {
        document.querySelectorAll('#dayTabs .day-tab').forEach((t) => t.classList.remove('active'));
        tab.classList.add('active');
        renderSchedule(tab.getAttribute('data-day'));
      });
    });
  }
});