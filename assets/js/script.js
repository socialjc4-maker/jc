// script.js — J&C Social Analysé Logic

// Move everything into DOMContentLoaded to avoid timing issues
document.addEventListener('DOMContentLoaded', () => {
  const isDashboard = document.getElementById('profilContent');

  if (isDashboard) {
    // Mock data
    const mockProfiles = [
      { id: 1, platform: 'Facebook', name: 'Tech Insights', url: 'facebook.com/techinsights', followers: 12500 },
      { id: 2, platform: 'Instagram', name: 'Design Trends', url: 'instagram.com/designtrends', followers: 28700 },
      { id: 3, platform: 'TikTok', name: 'Quick Hacks', url: 'tiktok.com/@quickhacks', followers: 104200 },
      { id: 4, platform: 'Pinterest', name: 'Home Ideas', url: 'pinterest.com/homeideas', followers: 45300 },
      { id: 5, platform: 'Tumblr', name: 'Art Collective', url: 'artcollective.tumblr.com', followers: 8750 }
    ];

    const mockPosts = [
      { id: 1, platform: 'Instagram', description: 'Neue UI-Design-Trends, die 2025 beliebt sind', timestamp: '2025-11-15T14:30:00', url: 'instagram.com/p/abc123', commentsCount: 42, likes: 387, commentLikes: 156 },
      { id: 2, platform: 'TikTok', description: '5-Sekunden-CSS-Übergangstricks, die Sie kennen sollten', timestamp: '2025-11-16T09:15:00', url: 'tiktok.com/@quickhacks/video/def456', commentsCount: 128, likes: 9450, commentLikes: 1230 },
      { id: 3, platform: 'Facebook', description: 'Wie wir unser Analyse-Dashboard für bessere UX neu gestaltet haben', timestamp: '2025-11-17T16:45:00', url: 'facebook.com/techinsights/posts/ghi789', commentsCount: 87, likes: 1250, commentLikes: 432 }
    ];

    const mockComments = [
      { id: 1, author: 'Jane Doe', text: 'Dieses Design ist absolut atemberaubend! Die Farbkombination gefällt mir sehr.', timestamp: '2025-11-15T15:20:00', sentiment: 'positive', sentimentScore: 0.89 },
      { id: 2, author: 'John Smith', text: 'Der Übergangseffekt ist glatt, aber die Ladezeit könnte besser sein.', timestamp: '2025-11-15T16:05:00', sentiment: 'neutral', sentimentScore: 0.45 },
      { id: 3, author: 'Alex Johnson', text: 'Nicht beeindruckt. Fühlt sich an wie eine Kopie des Designs vom letzten Jahr.', timestamp: '2025-11-15T17:30:00', sentiment: 'negative', sentimentScore: 0.21 },
      { id: 4, author: 'Sarah Williams', text: 'Würde gerne ein Tutorial sehen, wie Sie diesen Effekt erreicht haben!', timestamp: '2025-11-15T18:15:00', sentiment: 'positive', sentimentScore: 0.78 },
      { id: 5, author: 'Mike Brown', text: 'Die Animationen sind zu ablenkend. Bitte fügen Sie eine Option hinzu, um sie auszuschalten.', timestamp: '2025-11-16T10:30:00', sentiment: 'negative', sentimentScore: 0.32 }
    ];

    // State
    let activePlatform = 'all';
    let activeCategory = 'profil';
    let selectedProfile = mockProfiles[0];
    let selectedPost = mockPosts[0];
    let comments = [...mockComments];

    // DOM Elements
    const platformTabs = document.querySelectorAll('.platform-tab');
    const categoryTabs = Array.from(document.querySelectorAll('.category-tab'));
    const sections = {
      profil: document.getElementById('profilContent'),
      beitrag: document.getElementById('beitragContent'),
      kommentare: document.getElementById('kommentareContent'),
      textanalyse: document.getElementById('textanalyseContent')
    };
    const profilesTableBody = document.getElementById('profilesTableBody');
    const postsTableBody = document.getElementById('postsTableBody');
    const commentsTableBody = document.getElementById('commentsTableBody');
    const selectedProfileDetails = document.getElementById('selectedProfileDetails');
    const selectedPostDetails = document.getElementById('selectedPostDetails');
    const overallSentimentEl = document.getElementById('overallSentiment');
    const textToAnalyze = document.getElementById('textToAnalyze');
    const analyzeBtn = document.getElementById('analyzeBtn');
    const analysisResult = document.getElementById('analysisResult');

    // Helper: Platform Icons
    function getPlatformIcon(platform) {
      const icons = {
        facebook: '<span class="platform-badge facebook">F</span>',
        instagram: '<span class="platform-badge instagram">I</span>',
        tiktok: '<span class="platform-badge tiktok">T</span>',
        pinterest: '<span class="platform-badge pinterest">P</span>',
        tumblr: '<span class="platform-badge tumblr">T</span>'
      };
      return icons[platform.toLowerCase()] || '<span class="platform-badge">?</span>';
    }

    // Helper: Sentiment Badges
    function getSentimentBadge(sentiment, score) {
      const colors = {
        positive: 'sentiment-positive',
        neutral: 'sentiment-neutral',
        negative: 'sentiment-negative'
      };
      return `<span class="badge ${colors[sentiment]}">${sentiment} (${Math.round(score * 100)}%)</span>`;
    }

    // Helper: Sentiment Icons
    function getSentimentIcon(sentiment) {
      const icons = {
        positive: '<i class="fas fa-smile sentiment-positive"></i>',
        neutral: '<i class="fas fa-meh sentiment-neutral"></i>',
        negative: '<i class="fas fa-frown sentiment-negative"></i>'
      };
      return icons[sentiment] || icons.neutral;
    }

    // Fake sentiment analysis
    function analyzeSentiment(text) {
      const lower = text.toLowerCase();
      let score = 0.5;

      if (
        lower.includes('gut') ||
        lower.includes('toll') ||
        lower.includes('super') ||
        lower.includes('liebe')
      ) {
        score = 0.9;
      } else if (
        lower.includes('schlecht') ||
        lower.includes('schwach') ||
        lower.includes('langsam') ||
        lower.includes('nicht')
      ) {
        score = 0.2;
      }

      return {
        sentiment: score > 0.7 ? 'positive' : score < 0.4 ? 'negative' : 'neutral',
        score
      };
    }

    // Overall sentiment calculation
    function calculateOverallSentiment() {
      if (comments.length === 0) return { sentiment: 'neutral', score: 0.5 };
      const avg = comments.reduce((sum, c) => sum + c.sentimentScore, 0) / comments.length;
      return {
        sentiment: avg > 0.7 ? 'positive' : avg < 0.4 ? 'negative' : 'neutral',
        score: avg
      };
    }

    // UI Update Function
    function updateUI() {
      const filteredProfiles =
        activePlatform === 'all'
          ? mockProfiles
          : mockProfiles.filter(p => p.platform.toLowerCase() === activePlatform);

      const filteredPosts =
        activePlatform === 'all'
          ? mockPosts
          : mockPosts.filter(p => p.platform.toLowerCase() === activePlatform);

      if (profilesTableBody) {
        profilesTableBody.innerHTML = '';
        filteredProfiles.forEach(p => {
          const tr = document.createElement('tr');
          tr.className = selectedProfile && selectedProfile.id === p.id ? 'selected' : '';
          tr.innerHTML = `
            <td>${getPlatformIcon(p.platform)} ${p.platform}</td>
            <td>${p.name}</td>
            <td><a href="https://${p.url}" target="_blank" class="link">${p.url}</a></td>
            <td>${p.followers.toLocaleString()}</td>
          `;
          tr.addEventListener('click', () => {
            selectedProfile = p;
            updateUI();
          });
          profilesTableBody.appendChild(tr);
        });
      }

      if (postsTableBody) {
        postsTableBody.innerHTML = '';
        filteredPosts.forEach(p => {
          const tr = document.createElement('tr');
          tr.className = selectedPost && selectedPost.id === p.id ? 'selected' : '';
          tr.innerHTML = `
            <td>${getPlatformIcon(p.platform)} ${p.platform}</td>
            <td>${p.description}</td>
            <td>${new Date(p.timestamp).toLocaleString('de-DE')}</td>
            <td>
              <i class="fas fa-comment"></i> ${p.commentsCount} •
              <i class="fas fa-heart"></i> ${p.likes} •
              <i class="fas fa-thumbs-up"></i> ${p.commentLikes}
            </td>
          `;
          tr.addEventListener('click', () => {
            selectedPost = p;
            updateUI();
          });
          postsTableBody.appendChild(tr);
        });
      }

      if (commentsTableBody) {
        commentsTableBody.innerHTML = '';
        comments.forEach(c => {
          const tr = document.createElement('tr');
          tr.innerHTML = `
            <td>${c.author}</td>
            <td>${c.text}</td>
            <td>${new Date(c.timestamp).toLocaleString('de-DE')}</td>
            <td>${getSentimentIcon(c.sentiment)} ${getSentimentBadge(c.sentiment, c.sentimentScore)}</td>
          `;
          commentsTableBody.appendChild(tr);
        });
      }

      if (selectedProfile && selectedProfileDetails) {
        selectedProfileDetails.innerHTML = `
          <h3>Ausgewähltes Profil</h3>
          <div class="profile-grid">
            <div class="detail-card">
              <div class="detail-label">Plattform</div>
              <div class="detail-value">${getPlatformIcon(selectedProfile.platform)} ${selectedProfile.platform}</div>
            </div>
            <div class="detail-card">
              <div class="detail-label">Profilname</div>
              <div class="detail-value">${selectedProfile.name}</div>
            </div>
            <div class="detail-card">
              <div class="detail-label">Profil-URL</div>
              <div class="detail-value link">${selectedProfile.url}</div>
            </div>
            <div class="detail-card">
              <div class="detail-label">Follower</div>
              <div class="detail-value">${selectedProfile.followers.toLocaleString()}</div>
            </div>
          </div>
        `;
        selectedProfileDetails.classList.remove('hidden');
      }

      if (selectedPost && selectedPostDetails) {
        selectedPostDetails.innerHTML = `
          <h3>Ausgewählter Beitrag</h3>
          <div class="post-grid">
            <div>
              <p><strong>${getPlatformIcon(selectedPost.platform)} ${selectedPost.platform}</strong></p>
              <p>${selectedPost.description}</p>
              <p class="detail-label">Veröffentlicht am: ${new Date(selectedPost.timestamp).toLocaleString('de-DE')}</p>
              <a href="${selectedPost.url}" target="_blank" class="link">Zum Beitrag</a>
            </div>
            <div class="detail-card">
              <h4>Interaktionen</h4>
              <p><i class="fas fa-comment"></i> Kommentare: <strong>${selectedPost.commentsCount}</strong></p>
              <p><i class="fas fa-heart"></i> Likes: <strong>${selectedPost.likes}</strong></p>
              <p><i class="fas fa-thumbs-up"></i> Kommentar-Likes: <strong>${selectedPost.commentLikes}</strong></p>
            </div>
          </div>
        `;
        selectedPostDetails.classList.remove('hidden');
      }

      if (overallSentimentEl) {
        const os = calculateOverallSentiment();
        overallSentimentEl.innerHTML = `
          <div>
            <h3>Gesamtbewertung Kommentare</h3>
            <p>${comments.length} Kommentare analysiert</p>
          </div>
          <div style="display:flex;align-items:center;gap:0.75rem;">
            ${getSentimentIcon(os.sentiment)}
            <div>
              <div class="font-medium">${os.sentiment}</div>
              <div class="detail-label">${Math.round(os.score * 100)}% Übereinstimmung</div>
            </div>
          </div>
        `;
      }

      // Optional: show/hide sections based on activeCategory (if du das später nutzen willst)
      Object.entries(sections).forEach(([key, el]) => {
        if (!el) return;
        if (key === activeCategory) {
          el.classList.remove('hidden');
        } else {
          el.classList.add('hidden');
        }
      });
    }

    // Subcategory functions
    function showSubcategoryContent(platformName, subcat) {
      const content = document.getElementById('subcategoryContent');
      if (!content) return;

      const fields = {
        facebook: {
          'profil-analyse': ['Follower-Wachstum', 'Engagement-Rate', 'Demografie'],
          'beitrag-analyse': ['Reichweite', 'Interaktionen', 'Beste Posting-Zeiten']
        },
        instagram: {
          'profil-analyse': ['Follower-Entwicklung', 'Story-Performance', 'Bio-Klicks'],
          'beitrag-analyse': ['Likes pro Beitrag', 'Kommentar-Rate', 'Hashtag-Effektivität']
        }
      };

      const list =
        fields[platformName] && fields[platformName][subcat]
          ? fields[platformName][subcat]
          : [];

      content.innerHTML = `<h2 style="margin-bottom:1rem;">${
        platformName.charAt(0).toUpperCase() + platformName.slice(1)
      } – ${subcat.replace(/-/g, ' ').replace(/\b\w/g, l => l.toUpperCase())}</h2>`;

      if (list.length) {
        content.innerHTML += `<ul style="margin-bottom:1rem;">${list
          .map(f => `<li style="margin-bottom:0.5rem;">${f}</li>`)
          .join('')}</ul>`;
      } else {
        content.innerHTML += `<p style="color:var(--gray-400);">Hier werden die Daten und Funktionen für <strong>${subcat.replace(
          /-/g,
          ' '
        )}</strong> von <strong>${
          platformName.charAt(0).toUpperCase() + platformName.slice(1)
        }</strong> angezeigt.</p>`;
      }

      content.style.display = 'block';
    }

    function hideSubcategoryContent() {
      const content = document.getElementById('subcategoryContent');
      if (content) content.style.display = 'none';
    }

    // Text analysis
    if (analyzeBtn) {
      analyzeBtn.addEventListener('click', () => {
        if (!textToAnalyze) return;

        const text = textToAnalyze.value.trim();
        if (!text) return;

        const result = analyzeSentiment(text);

        if (analysisResult) {
          analysisResult.innerHTML = `
            <h4>Analyseergebnis</h4>
            <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:1.5rem;">
              <div>
                <p class="detail-label">Eingegebener Text:</p>
                <p class="italic">&quot;${text}&quot;</p>
              </div>
              <div style="text-align:center;min-width:120px;">
                <div style="font-size:2rem;margin-bottom:0.5rem;">${getSentimentIcon(
                  result.sentiment
                )}</div>
                <div class="font-medium">${result.sentiment}</div>
                <div class="detail-label">${Math.round(
                  result.score * 100
                )}% Übereinstimmung</div>
                <div style="width:100%;height:6px;background:rgba(255,255,255,0.1);border-radius:3px;margin-top:0.5rem;">
                  <div style="width:${
                    result.score * 100
                  }%;height:100%;border-radius:3px;background:linear-gradient(90deg, var(--primary-500), var(--secondary-500));"></div>
                </div>
              </div>
            </div>
          `;
          analysisResult.classList.remove('hidden');
        }
      });
    }

    // Event listeners
    if (platformTabs) {
      platformTabs.forEach(btn => {
        btn.addEventListener('click', () => {
          activePlatform = btn.dataset.platform;
          updateUI();
        });
      });
    }

    if (categoryTabs) {
      categoryTabs.forEach(btn => {
        btn.addEventListener('click', () => {
          activeCategory = btn.dataset.category;
          updateUI();
        });
      });
    }

    // Init
    updateUI();

    // Expose globally for inline HTML usage
    window.showSubcategoryContent = showSubcategoryContent;
    window.hideSubcategoryContent = hideSubcategoryContent;
  }

  // Non-dashboard global logic
  const searchToggle = document.getElementById('searchToggle');
  const searchContainer = document.getElementById('searchContainer');
  const searchClose = document.getElementById('searchClose');

  if (searchToggle && searchContainer) {
    searchToggle.addEventListener('click', () => {
      searchContainer.classList.toggle('active');
    });
  }

  if (searchClose && searchContainer) {
    searchClose.addEventListener('click', () => {
      searchContainer.classList.remove('active');
    });
  }

  const userMenuToggle = document.getElementById('userMenuToggle');
  const userDropdown = document.getElementById('userDropdown');

  if (userMenuToggle && userDropdown) {
    userMenuToggle.addEventListener('click', () => {
      userDropdown.classList.toggle('active');
    });

    document.addEventListener('click', e => {
      if (!userMenuToggle.contains(e.target) && !userDropdown.contains(e.target)) {
        userDropdown.classList.remove('active');
      }
    });
  }

  const togglePassword = document.getElementById('toggle-password');
  const passwordInput = document.getElementById('password');
  const passwordIcon = document.getElementById('password-icon');

  if (togglePassword && passwordInput && passwordIcon) {
    togglePassword.addEventListener('click', () => {
      const type =
        passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
      passwordInput.setAttribute('type', type);
      passwordIcon.classList.toggle('fa-eye');
      passwordIcon.classList.toggle('fa-eye-slash');
    });
  }
});
