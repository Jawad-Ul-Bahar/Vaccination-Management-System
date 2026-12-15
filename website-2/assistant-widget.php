<!-- VaxiCare Assistant: live availability, booking and tracking help -->
<button type="button" id="vaxAssistantBtn" class="vax-assistant-btn" aria-label="Open VaxiCare Assistant">
    <i class="fa fa-comments me-2"></i>VaxiCare Assistant
</button>
<section id="vaxAssistant" class="vax-assistant" aria-label="VaxiCare Assistant">
    <div class="vax-assistant-head">
        <strong><i class="fa fa-syringe me-2"></i>VaxiCare Assistant</strong>
        <small>Instant answers from live vaccine, hospital and appointment data.</small>
    </div>
    <div id="vaxAssistantLog" class="vax-assistant-log">
        <div class="vax-msg bot">Assalam-o-Alaikum! I can check which vaccines are in stock, list active hospitals, explain booking, and show your appointment status. Try a question below.</div>
    </div>
    <div class="vax-chips">
        <button type="button" class="vax-chip">Is the Polio vaccine available?</button>
        <button type="button" class="vax-chip">Which hospitals are active?</button>
        <button type="button" class="vax-chip">How do I book an appointment?</button>
        <button type="button" class="vax-chip">What is my appointment status?</button>
    </div>
    <form id="vaxAssistantForm" class="vax-assistant-form">
        <input id="vaxAssistantInput" class="form-control" type="text" placeholder="Ask about vaccines, hospitals, booking…" autocomplete="off">
        <button class="btn btn-primary px-4" type="submit">Ask</button>
    </form>
</section>
<script src="js/vaxicare-assistant.js"></script>
