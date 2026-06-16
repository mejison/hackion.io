<div>
    <livewire:frontend.lessons.current-question :current-question="$currentQuestion"/>

    {{-- Footer (Lesson)
      ================================================== --}}
    <footer id="footer-lesson" class="footer-lesson">
        <div class="container">
            <livewire:frontend.lessons.questions-menu :current-question="$currentQuestion" :lesson="$lesson"/>
        </div>
        <div class="footer-lesson-overlay"></div>
    </footer>
    {{-- Footer (Lesson) / End --}}
</div>
