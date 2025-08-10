<script setup>
import { ref } from 'vue';

// Menerima properti 'holdings' yang dikirim dari DashboardController
const props = defineProps({
    holdings: Array,
});

// Mendefinisikan kolom-kolom untuk q-table
const columns = ref([
    { name: 'asset', required: true, label: 'Aset', align: 'left', field: 'asset_symbol', sortable: true },
    { name: 'quantity', align: 'right', label: 'Jumlah', field: 'total_quantity', format: val => val.toFixed(8), sortable: true },
    { name: 'avg_cost', align: 'right', label: 'Harga Beli Rata-rata (Rp)', field: 'average_cost_rp', format: val => parseFloat(val).toLocaleString('id-ID'), sortable: true },
    { name: 'total_cost', align: 'right', label: 'Total Modal (Rp)', field: 'total_cost_basis_rp', format: val => parseFloat(val).toLocaleString('id-ID'), sortable: true },
    { name: 'current_value', align: 'right', label: 'Nilai Saat Ini (Rp)', field: 'current_value', sortable: true },
    { name: 'pnl', align: 'right', label: 'Unrealized P/L', field: 'pnl', sortable: true },
]);

// Menambahkan data kalkulasi ke holdings (untuk sementara)
const rows = ref(props.holdings.map(h => {
    // TODO: Ganti angka statis ini dengan data dari API harga real-time
    const currentPrice = h.asset_symbol === 'IDR' ? 1 : 55000000; // Contoh harga statis untuk BTC
    const currentValue = h.total_quantity * currentPrice;
    const pnl = currentValue - h.total_cost_basis_rp;
    return {
        ...h,
        current_value: currentValue.toLocaleString('id-ID'),
        pnl: pnl.toLocaleString('id-ID'),
    }
}));

</script>

<template>
    <q-page padding>
        <div class="text-h4 q-mb-md">Dashboard Portofolio</div>

        <q-table
            title="Ringkasan Aset"
            :rows="rows"
            :columns="columns"
            row-key="asset_symbol"
            flat
            bordered
        />

        <div class="q-mt-lg">
            <q-btn
                label="Tambah Transaksi"
                color="primary"
                icon="add"
                @click="$inertia.get(route('transactions.create'))"
            />
        </div>
    </q-page>
</template>

<style>
/* Styling untuk P/L bisa ditambahkan di sini nanti */
</style>
