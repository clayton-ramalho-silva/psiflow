<div x-data="clinicalTimeline()" @clinical-record-created.window="addCard($event.detail.card)">
    <div x-ref="container" class="clinical-timeline">
        <template x-for="card in cards" :key="card.id">
            <div x-html="card.html"></div>
        </template>
    </div>
</div>

<script>
function clinicalTimeline() {
    return {
        cards: [],
        addCard(html) {
            this.cards.unshift({ id: Date.now(), html: html });
        }
    };
}
</script>
