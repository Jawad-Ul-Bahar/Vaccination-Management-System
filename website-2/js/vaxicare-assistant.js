// VaxiCare Assistant widget — talks to ai-assistant.php (live database answers).
(function () {
  var btn = document.getElementById('vaxAssistantBtn');
  var panel = document.getElementById('vaxAssistant');
  var log = document.getElementById('vaxAssistantLog');
  var form = document.getElementById('vaxAssistantForm');
  var input = document.getElementById('vaxAssistantInput');
  if (!btn || !panel || !log || !form || !input) return;

  function addMessage(text, who, links) {
    var bubble = document.createElement('div');
    bubble.className = 'vax-msg ' + who;
    bubble.textContent = text;
    if (links && links.length) {
      var row = document.createElement('div');
      row.style.marginTop = '.55rem';
      row.style.display = 'flex';
      row.style.flexWrap = 'wrap';
      row.style.gap = '.4rem';
      links.forEach(function (link) {
        var a = document.createElement('a');
        a.href = link.href;
        a.textContent = link.label;
        a.className = 'btn btn-sm btn-primary';
        row.appendChild(a);
      });
      bubble.appendChild(row);
    }
    log.appendChild(bubble);
    log.scrollTop = log.scrollHeight;
    return bubble;
  }

  function ask(question) {
    if (!question.trim()) return;
    addMessage(question, 'user');
    var pending = addMessage('Checking live vaccine and hospital data…', 'bot');
    fetch('ai-assistant.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ message: question })
    })
      .then(function (r) { return r.json(); })
      .then(function (data) {
        pending.remove();
        addMessage(data.answer || 'Sorry, I could not answer that just now.', 'bot', data.links || []);
      })
      .catch(function () {
        pending.remove();
        addMessage('The assistant could not reach the server. Please check that MySQL is running and try again.', 'bot');
      });
  }

  btn.addEventListener('click', function () {
    panel.classList.toggle('open');
    if (panel.classList.contains('open')) input.focus();
  });
  form.addEventListener('submit', function (e) {
    e.preventDefault();
    var q = input.value;
    input.value = '';
    ask(q);
  });
  document.querySelectorAll('.vax-chip').forEach(function (chip) {
    chip.addEventListener('click', function () { ask(chip.textContent.trim()); });
  });
})();
