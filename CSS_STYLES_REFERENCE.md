/* ========================================
   CSS STYLES APPLIED TO page.blade.php
   ======================================== */

/* HOME PAGE (when $page->slug === 'home') */
/* ========================================== */

/* Main hero section container */
.hero-premium {
    position: relative;
    min-height: 100vh;
    display: flex;
    align-items: center;
    background: linear-gradient(135deg, #0F172A 0%, #1E293B 50%, #334155 100%);
    overflow: hidden;
    padding: 100px 0 80px;
}

/* Animated particles in background */
.hero-particles {
    position: absolute;
    inset: 0;
    background-image: 
        radial-gradient(circle at 20% 50%, rgba(102, 126, 234, 0.05) 0%, transparent 50%),
        radial-gradient(circle at 80% 80%, rgba(118, 75, 162, 0.05) 0%, transparent 50%);
    z-index: 1;
}

/* Floating gradient orbs (background decoration) */
.hero-gradient-orb {
    position: absolute;
    border-radius: 50%;
    filter: blur(120px);
    opacity: 0.3;
    animation: float-orb 20s ease-in-out infinite;
    z-index: 1;
}

.hero-gradient-orb-1 {
    width: 600px;
    height: 600px;
    background: linear-gradient(135deg, #667EEA 0%, #764BA2 100%);
    top: -300px;
    left: -200px;
}

.hero-gradient-orb-2 {
    width: 500px;
    height: 500px;
    background: linear-gradient(135deg, #F59E0B 0%, #EF4444 100%);
    bottom: -250px;
    right: -150px;
    animation-delay: -10s;
}

/* Badge styling */
.hero-premium-badge {
    display: inline-flex;
    align-items: center;
    gap: 12px;
    padding: 12px 24px;
    background: rgba(255, 255, 255, 0.08);
    backdrop-filter: blur(20px);
    border: 1px solid rgba(255, 255, 255, 0.2);
    border-radius: 100px;
    margin-bottom: 32px;
    transition: all 0.4s ease;
}

.badge-icon {
    color: #F59E0B;
    font-size: 1.25rem;
    animation: pulse-icon 2s ease-in-out infinite;
}

.badge-text {
    color: rgba(255, 255, 255, 0.9);
    font-size: 0.9375rem;
    font-weight: 600;
}

/* Main hero title */
.hero-premium-title {
    font-size: 5rem;
    font-weight: 900;
    line-height: 1.1;
    color: #ffffff;
    margin-bottom: 28px;
    letter-spacing: -0.04em;
}

.title-gradient {
    background: linear-gradient(135deg, #667EEA 0%, #A78BFA 50%, #EC4899 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    display: inline-block;
}

/* Description text */
.hero-premium-description {
    font-size: 1.25rem;
    line-height: 1.8;
    color: rgba(255, 255, 255, 0.8);
    margin-bottom: 40px;
    max-width: 600px;
}

/* Action buttons */
.hero-premium-actions {
    display: flex;
    gap: 20px;
    flex-wrap: wrap;
    margin-bottom: 48px;
}

.btn-premium {
    position: relative;
    display: inline-flex;
    align-items: center;
    gap: 12px;
    padding: 18px 36px;
    font-size: 1.0625rem;
    font-weight: 700;
    border-radius: 14px;
    overflow: hidden;
    transition: all 0.4s ease;
    border: none;
    text-decoration: none;
    cursor: pointer;
}

.btn-premium-primary {
    background: linear-gradient(135deg, #667EEA 0%, #764BA2 100%);
    color: #ffffff;
    box-shadow: 0 10px 40px rgba(102, 126, 234, 0.4);
}

.btn-premium-primary:hover {
    transform: translateY(-4px) scale(1.02);
    box-shadow: 0 20px 60px rgba(102, 126, 234, 0.6);
}

.btn-premium-secondary {
    background: rgba(255, 255, 255, 0.1);
    backdrop-filter: blur(20px);
    border: 2px solid rgba(255, 255, 255, 0.2);
    color: #ffffff;
}

.btn-premium-secondary:hover {
    background: rgba(255, 255, 255, 0.2);
    border-color: rgba(255, 255, 255, 0.4);
    transform: translateY(-4px);
}

/* Trust indicators bar */
.hero-trust-bar {
    display: flex;
    align-items: center;
    gap: 32px;
    padding: 24px 32px;
    background: rgba(255, 255, 255, 0.05);
    backdrop-filter: blur(20px);
    border: 1px solid rgba(255, 255, 255, 0.1);
    border-radius: 20px;
}

.trust-item {
    display: flex;
    align-items: center;
    gap: 16px;
}

.trust-value {
    font-size: 1.75rem;
    font-weight: 800;
    color: #ffffff;
}

.trust-label {
    font-size: 0.875rem;
    color: rgba(255, 255, 255, 0.6);
}

/* Dashboard preview */
.hero-premium-visual {
    position: relative;
    height: 600px;
}

.dashboard-frame {
    width: 100%;
    height: 100%;
    background: rgba(255, 255, 255, 0.05);
    backdrop-filter: blur(20px);
    border: 1px solid rgba(255, 255, 255, 0.2);
    border-radius: 24px;
    overflow: hidden;
    box-shadow: 0 30px 80px rgba(0, 0, 0, 0.4);
}

/* Floating stat cards over hero */
.floating-stat-card {
    position: absolute;
    padding: 20px 24px;
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(20px);
    border: 1px solid rgba(255, 255, 255, 0.5);
    border-radius: 16px;
    box-shadow: 0 20px 50px rgba(0, 0, 0, 0.15);
    min-width: 220px;
    animation: float-card 6s ease-in-out infinite;
    cursor: pointer;
    transition: transform 0.3s ease;
}

.floating-stat-card:hover {
    transform: scale(1.05);
}

/* Stats showcase section */
.stats-showcase {
    padding: 80px 0;
    background: linear-gradient(to bottom, #F8FAFC 0%, #ffffff 100%);
}

.stats-premium-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 32px;
}

.stat-premium-card {
    position: relative;
    padding: 40px 32px;
    background: #ffffff;
    border: 1px solid rgba(226, 232, 240, 0.8);
    border-radius: 24px;
    overflow: hidden;
    transition: all 0.5s ease;
}

.stat-premium-card:hover {
    transform: translateY(-12px);
    box-shadow: 0 30px 70px rgba(102, 126, 234, 0.15);
    border-color: rgba(102, 126, 234, 0.3);
}

.stat-premium-number {
    font-size: 3rem;
    font-weight: 900;
    color: #1e293b;
    margin-bottom: 12px;
}

.stat-premium-label {
    font-size: 1.125rem;
    font-weight: 600;
    color: #64748b;
    margin-bottom: 16px;
}

/* Features section */
.features-premium {
    padding: 120px 0;
    background: #ffffff;
}

.section-header-premium {
    text-align: center;
    margin-bottom: 80px;
}

.section-title-premium {
    font-size: 3.5rem;
    font-weight: 900;
    color: #1e293b;
    margin-bottom: 24px;
    line-height: 1.2;
}

.title-highlight {
    background: linear-gradient(135deg, #667EEA 0%, #764BA2 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

/* Bento grid layout */
.features-bento-grid {
    display: grid;
    grid-template-columns: repeat(12, 1fr);
    gap: 24px;
    grid-auto-rows: minmax(200px, auto);
}

.bento-item {
    position: relative;
    padding: 40px;
    border-radius: 24px;
    overflow: hidden;
    cursor: pointer;
    transition: all 0.5s ease;
}

.bento-large-1 {
    grid-column: span 7;
    grid-row: span 2;
}

.bento-large-2 {
    grid-column: span 7;
    grid-row: span 2;
}

.bento-medium-1 {
    grid-column: span 5;
}

.bento-medium-2 {
    grid-column: span 5;
}

.bento-small-1 {
    grid-column: span 6;
}

.bento-small-2 {
    grid-column: span 6;
}

/* CTA section */
.cta-premium {
    position: relative;
    padding: 140px 0;
    background: linear-gradient(135deg, #0F172A 0%, #1E293B 100%);
    overflow: hidden;
}

.cta-premium-title {
    font-size: 4.5rem;
    font-weight: 900;
    color: #ffffff;
    line-height: 1.2;
    margin-bottom: 28px;
}

.btn-cta-premium {
    position: relative;
    display: inline-flex;
    align-items: center;
    gap: 16px;
    padding: 24px 56px;
    font-size: 1.125rem;
    font-weight: 800;
    color: #1e293b;
    background: #ffffff;
    border-radius: 16px;
    text-decoration: none;
    overflow: hidden;
    transition: all 0.4s ease;
    box-shadow: 0 20px 60px rgba(255, 255, 255, 0.2);
}

.btn-cta-premium:hover {
    transform: translateY(-6px) scale(1.05);
    box-shadow: 0 30px 80px rgba(255, 255, 255, 0.3);
}

/* ========================================== */
/* NON-HOME PAGES (regular pages) */
/* ========================================== */

.page-content-premium {
    position: relative;
    padding: 120px 0;
    background: linear-gradient(135deg, #F8FAFC 0%, #ffffff 50%, #F8FAFC 100%);
    min-height: 100vh;
    overflow: hidden;
}

.page-content-bg {
    position: absolute;
    inset: 0;
    z-index: 1;
}

.content-gradient-orb {
    position: absolute;
    border-radius: 50%;
    filter: blur(100px);
    opacity: 0.2;
    animation: float-orb 20s ease-in-out infinite;
}

.page-header {
    text-align: center;
    margin-bottom: 60px;
}

.page-title {
    font-size: 4rem;
    font-weight: 900;
    color: #1e293b;
    line-height: 1.2;
    margin-bottom: 20px;
    letter-spacing: -0.03em;
    background: linear-gradient(135deg, #1e293b 0%, #667EEA 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.page-subtitle {
    font-size: 1.375rem;
    line-height: 1.7;
    color: #64748b;
}

.page-article {
    background: #ffffff;
    padding: 60px;
    border-radius: 24px;
    box-shadow: 0 10px 60px rgba(0, 0, 0, 0.08);
    border: 1px solid rgba(226, 232, 240, 0.8);
    position: relative;
    overflow: hidden;
}

.page-article::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: linear-gradient(90deg, #667EEA 0%, #764BA2 50%, #10B981 100%);
}

.article-content {
    font-size: 1.125rem;
    line-height: 1.9;
    color: #475569;
}

.article-content h1 {
    font-size: 3rem;
    font-weight: 800;
    color: #1e293b;
    margin-bottom: 1.5rem;
    margin-top: 3rem;
    line-height: 1.3;
}

.article-content h2 {
    font-size: 2.25rem;
    font-weight: 700;
    color: #1e293b;
    margin-bottom: 1.25rem;
    margin-top: 2.5rem;
}

.article-content h3 {
    font-size: 1.75rem;
    font-weight: 700;
    color: #334155;
    margin-bottom: 1rem;
    margin-top: 2rem;
}

.article-content p {
    margin-bottom: 1.5rem;
    color: #475569;
}

.article-content a {
    color: #667EEA;
    text-decoration: none;
    font-weight: 600;
    transition: all 0.3s ease;
    position: relative;
}

.article-content a::after {
    content: '';
    position: absolute;
    bottom: -2px;
    left: 0;
    width: 0;
    height: 2px;
    background: linear-gradient(90deg, #667EEA 0%, #764BA2 100%);
    transition: width 0.3s ease;
}

.article-content a:hover::after {
    width: 100%;
}

.article-content ul,
.article-content ol {
    margin: 1.5rem 0;
    padding-left: 2rem;
}

.article-content li {
    margin-bottom: 0.75rem;
    color: #475569;
    line-height: 1.8;
}

.article-content blockquote {
    margin: 2rem 0;
    padding: 1.5rem 2rem;
    background: linear-gradient(135deg, rgba(102, 126, 234, 0.05) 0%, rgba(118, 75, 162, 0.05) 100%);
    border-left: 4px solid #667EEA;
    border-radius: 0 12px 12px 0;
    font-style: italic;
    color: #334155;
    font-size: 1.125rem;
}

.article-content img {
    max-width: 100%;
    height: auto;
    border-radius: 16px;
    margin: 2.5rem 0;
    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.1);
    transition: transform 0.4s ease, box-shadow 0.4s ease;
}

.article-content img:hover {
    transform: scale(1.02) translateY(-4px);
    box-shadow: 0 30px 80px rgba(0, 0, 0, 0.15);
}

.article-content code {
    background: rgba(102, 126, 234, 0.1);
    padding: 0.25rem 0.625rem;
    border-radius: 6px;
    font-family: 'Courier New', 'Consolas', monospace;
    font-size: 0.9em;
    color: #667EEA;
    font-weight: 600;
}

.article-content pre {
    background: #1e293b;
    color: #e2e8f0;
    padding: 2rem;
    border-radius: 16px;
    overflow-x: auto;
    margin: 2rem 0;
    box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
}

.article-content table {
    width: 100%;
    border-collapse: collapse;
    margin: 2rem 0;
    background: #ffffff;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
}

.article-content table thead {
    background: linear-gradient(135deg, #667EEA 0%, #764BA2 100%);
}

.article-content table th {
    padding: 1rem 1.5rem;
    text-align: left;
    font-weight: 700;
    color: #ffffff;
}

.article-content table td {
    padding: 1rem 1.5rem;
    border-bottom: 1px solid #e2e8f0;
    color: #475569;
}

/* ========================================== */
/* ANIMATIONS */
/* ========================================== */

@keyframes float-orb {
    0%, 100% { transform: translate(0, 0) scale(1); }
    33% { transform: translate(30px, -30px) scale(1.1); }
    66% { transform: translate(-20px, 20px) scale(0.9); }
}

@keyframes float-card {
    0%, 100% { transform: translateY(0) rotate(0deg); }
    50% { transform: translateY(-20px) rotate(2deg); }
}

@keyframes pulse-icon {
    0%, 100% { opacity: 1; transform: scale(1); }
    50% { opacity: 0.7; transform: scale(1.1); }
}

@keyframes badge-glow {
    0% { transform: translateX(-100%); }
    100% { transform: translateX(100%); }
}

@keyframes shimmer {
    0% { left: -100%; }
    100% { left: 100%; }
}

@keyframes pulse-ring {
    0% { transform: scale(1); opacity: 1; }
    100% { transform: scale(1.2); opacity: 0; }
}

/* ========================================== */
/* RESPONSIVE DESIGN */
/* ========================================== */

@media (max-width: 768px) {
    .hero-premium-title { font-size: 2.75rem; }
    .hero-premium-actions { flex-direction: column; width: 100%; }
    .btn-premium { width: 100%; justify-content: center; }
    .hero-trust-bar { flex-direction: column; gap: 24px; }
    .hero-premium-visual { height: 500px; margin-top: 40px; }
    .section-title-premium { font-size: 2.25rem; }
    .cta-premium-title { font-size: 2.5rem; }
    .page-title { font-size: 2.5rem; }
    .page-article { padding: 40px 24px; }
}

@media (max-width: 576px) {
    .hero-premium-title { font-size: 2.25rem; }
    .section-title-premium { font-size: 2rem; }
    .cta-premium-title { font-size: 2rem; }
    .page-title { font-size: 2rem; }
    .page-article { padding: 30px 20px; }
    .article-content { font-size: 1rem; }
}
