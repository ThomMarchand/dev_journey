<footer class="bg-[#2D3A4A] text-[#B0BCCB] py-10 px-6 mt-auto">
  <div class="max-w-[1100px] mx-auto flex flex-wrap gap-6 items-center justify-between">

    <div class="font-extrabold text-[0.95rem] text-white">Thomas Marchand · Blog</div>

    <div class="flex flex-wrap gap-2">
      <button onclick="openModal('modal-legal')"
              class="text-[#8A9BB0] text-[0.82rem] px-3 py-1.5 rounded-md border border-[#3D4F62]
                     bg-transparent cursor-pointer hover:bg-[#3D4F62] hover:text-white transition-colors font-sans">
        Mentions légales
      </button>
      <button onclick="openModal('modal-privacy')"
              class="text-[#8A9BB0] text-[0.82rem] px-3 py-1.5 rounded-md border border-[#3D4F62]
                     bg-transparent cursor-pointer hover:bg-[#3D4F62] hover:text-white transition-colors font-sans">
        Politique de confidentialité
      </button>
      <a href="https://github.com/ThomMarchand" target="_blank" rel="noopener"
         class="text-[#8A9BB0] text-[0.82rem] px-3 py-1.5 rounded-md border border-[#3D4F62]
                hover:bg-[#3D4F62] hover:text-white transition-colors no-underline">
        GitHub <i class="ph ph-arrow-square-out"></i>
      </a>
      <a href="https://www.linkedin.com/in/thomas-marchand-developpeur-web-full-stack-front-end-back-end-france-javascript-node-react-vue" target="_blank" rel="noopener"
         class="text-[#8A9BB0] text-[0.82rem] px-3 py-1.5 rounded-md border border-[#3D4F62]
                hover:bg-[#3D4F62] hover:text-white transition-colors no-underline">
        LinkedIn <i class="ph ph-arrow-square-out"></i>
      </a>
      <a href="https://thomasmarchand.fr" target="_blank" rel="noopener"
         class="text-[#8A9BB0] text-[0.82rem] px-3 py-1.5 rounded-md border border-[#3D4F62]
                hover:bg-[#3D4F62] hover:text-white transition-colors no-underline">
        Mon site <i class="ph ph-arrow-square-out"></i>
      </a>
    </div>

    <div class="w-full text-center text-[0.78rem] text-[#4D6070] mt-5">
      © <?php echo date('Y'); ?> Thomas Marchand — Compagnons du Devoir, l'excellence appliquée au code.
    </div>
  </div>
</footer>

<!-- Modal mentions légales -->
<div id="modal-legal"
     class="hidden fixed inset-0 bg-black/50 z-[200] items-center justify-center p-6 modal-overlay">
  <div class="bg-white rounded-xl max-w-[640px] w-full max-h-[80vh] overflow-y-auto p-10 relative">
    <button onclick="closeModal('modal-legal')"
            class="absolute top-4 right-4 bg-[#D8D3CA] border-none rounded-lg w-9 h-9 cursor-pointer
                   text-lg flex items-center justify-center hover:bg-[#2D3A4A] hover:text-[#EDEAE4] transition-colors">
      <i class="ph ph-x"></i>
    </button>
    <h2 class="text-2xl font-extrabold mb-5">Mentions légales</h2>
    <p class="text-sm text-[#6B7A8D] leading-relaxed mb-3">
      <strong class="text-[#2D3A4A]">Responsable de la publication :</strong> Thomas Marchand
    </p>
    <p class="text-sm text-[#6B7A8D] leading-relaxed mb-3">
      <strong class="text-[#2D3A4A]">Contact :</strong> contact@thomasmarchand.fr
    </p>
    <p class="text-sm text-[#6B7A8D] leading-relaxed mb-3">
      <strong class="text-[#2D3A4A]">Hébergement :</strong> Ce site est hébergé par un prestataire tiers.
      Les coordonnées de l'hébergeur sont disponibles sur demande.
    </p>
    <p class="text-sm text-[#6B7A8D] leading-relaxed mb-3">
      Ce blog est une publication personnelle de Thomas Marchand, développeur Full-Stack &amp; DevOps,
      Compagnon du Devoir. Les opinions exprimées ici sont personnelles et n'engagent que leur auteur.
    </p>
    <p class="text-sm text-[#6B7A8D] leading-relaxed">
      Toute reproduction ou diffusion du contenu de ce site, même partielle, est soumise à autorisation préalable.
    </p>
  </div>
</div>

<!-- Modal confidentialité -->
<div id="modal-privacy"
     class="hidden fixed inset-0 bg-black/50 z-[200] items-center justify-center p-6 modal-overlay">
  <div class="bg-white rounded-xl max-w-[640px] w-full max-h-[80vh] overflow-y-auto p-10 relative">
    <button onclick="closeModal('modal-privacy')"
            class="absolute top-4 right-4 bg-[#D8D3CA] border-none rounded-lg w-9 h-9 cursor-pointer
                   text-lg flex items-center justify-center hover:bg-[#2D3A4A] hover:text-[#EDEAE4] transition-colors">
      <i class="ph ph-x"></i>
    </button>
    <h2 class="text-2xl font-extrabold mb-5">Politique de confidentialité</h2>
    <p class="text-sm text-[#6B7A8D] leading-relaxed mb-3">
      Ce site ne collecte aucune donnée personnelle à votre insu.
      Aucun cookie de tracking ou outil d'analyse tiers n'est utilisé.
    </p>
    <p class="text-sm text-[#6B7A8D] leading-relaxed mb-3">
      <strong class="text-[#2D3A4A]">Données de contact :</strong> Si vous nous contactez par e-mail,
      vos informations sont utilisées uniquement pour répondre à votre demande et ne sont jamais transmises à des tiers.
    </p>
    <p class="text-sm text-[#6B7A8D] leading-relaxed mb-3">
      <strong class="text-[#2D3A4A]">Liens externes :</strong> Ce site contient des liens vers GitHub et LinkedIn.
      Ces plateformes sont soumises à leurs propres politiques de confidentialité.
    </p>
    <p class="text-sm text-[#6B7A8D] leading-relaxed">
      Conformément au RGPD, vous disposez d'un droit d'accès, de rectification et de suppression de vos données.
      Pour toute demande : contact@thomasmarchand.fr
    </p>
  </div>
</div>

<script>
function openModal(id) {
  const el = document.getElementById(id);
  el.classList.remove('hidden');
  el.classList.add('flex');
}
function closeModal(id) {
  const el = document.getElementById(id);
  el.classList.add('hidden');
  el.classList.remove('flex');
}
document.querySelectorAll('.modal-overlay').forEach(el => {
  el.addEventListener('click', e => { if (e.target === el) closeModal(el.id); });
});
</script>

<?php wp_footer(); ?>
</body>
</html>
