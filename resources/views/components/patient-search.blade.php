<div x-data="patientSearch()">
    <input type="text" x-model="query" @input.debounce.300ms="search()" placeholder="Buscar paciente..." class="patient-search-input" />
    <ul class="patient-search-results">
        <template x-for="patient in results" :key="patient.id">
            <li @click="select(patient)" x-text="patient.display_code + ' - ' + patient.name"></li>
        </template>
    </ul>
</div>

<script>
function patientSearch() {
    return {
        query: '',
        results: [],
        async search() {
            if (this.query.trim().length < 2) {
                this.results = [];
                return;
            }
            const response = await fetch('/ajax/patients/search?query=' + encodeURIComponent(this.query), {
                headers: { 'Accept': 'application/json' }
            });
            this.results = await response.json();
        },
        select(patient) {
            this.$dispatch('patient-selected', patient);
            this.results = [];
            this.query = patient.name;
        }
    };
}
</script>
