<script setup>
import { useForm } from '@inertiajs/vue3';
import { ref } from 'vue';

// Menggunakan helper 'useForm' dari Inertia untuk mengelola data form,
// error validasi, dan state 'processing'.
const form = useForm({
    type: 'BUY',
    to_asset_symbol: 'BTC', // Contoh default
    to_amount: null,
    from_asset_symbol: 'IDR', // Contoh default
    from_amount: null,
    transaction_timestamp: new Date().toISOString().slice(0, 16), // Default ke waktu sekarang
});

// Fungsi yang akan dipanggil saat form disubmit
const submit = () => {
    // Mengirim data form ke backend menggunakan metode POST ke route yang bernama 'transactions.store'
    form.post(route('transactions.store'), {
        onSuccess: () => form.reset(), // Reset form jika berhasil
    });
};

const transactionTypes = ['BUY', 'SELL', 'SWAP']; // Opsi untuk dropdown tipe transaksi

</script>

<template>
    <q-page padding>
        <div class="row justify-center">
            <div class="col-12 col-md-8 col-lg-6">
                <q-card>
                    <q-card-section>
                        <div class="text-h6">Tambah Transaksi Baru</div>
                    </q-card-section>

                    <q-form @submit.prevent="submit">
                        <q-card-section class="q-gutter-md">
                            <q-select
                                outlined
                                v-model="form.type"
                                :options="transactionTypes"
                                label="Tipe Transaksi"
                                :error="!!form.errors.type"
                                :error-message="form.errors.type"
                            />

                            <div class="text-subtitle1">Aset Dibeli/Diterima</div>
                            <q-input
                                outlined
                                v-model="form.to_asset_symbol"
                                label="Simbol Aset (e.g., BTC, ETH)"
                                :error="!!form.errors.to_asset_symbol"
                                :error-message="form.errors.to_asset_symbol"
                            />
                            <q-input
                                outlined
                                v-model.number="form.to_amount"
                                label="Jumlah Aset"
                                type="number"
                                step="any"
                                :error="!!form.errors.to_amount"
                                :error-message="form.errors.to_amount"
                            />

                            <div class="text-subtitle1 q-mt-md">Aset Dijual/Digunakan</div>
                             <q-input
                                outlined
                                v-model="form.from_asset_symbol"
                                label="Simbol Aset (e.g., IDR, USDT)"
                                :error="!!form.errors.from_asset_symbol"
                                :error-message="form.errors.from_asset_symbol"
                            />
                            <q-input
                                outlined
                                v-model.number="form.from_amount"
                                label="Jumlah Aset"
                                type="number"
                                step="any"
                                :error="!!form.errors.from_amount"
                                :error-message="form.errors.from_amount"
                            />

                             <q-input
                                outlined
                                v-model="form.transaction_timestamp"
                                label="Waktu Transaksi"
                                type="datetime-local"
                                :error="!!form.errors.transaction_timestamp"
                                :error-message="form.errors.transaction_timestamp"
                            />

                        </q-card-section>

                        <q-card-actions align="right" class="q-pa-md">
                            <q-btn label="Reset" type="reset" color="grey" flat @click="form.reset()" />
                            <q-btn
                                label="Simpan Transaksi"
                                type="submit"
                                color="primary"
                                :loading="form.processing"
                                :disable="form.processing"
                            />
                        </q-card-actions>
                    </q-form>
                </q-card>
            </div>
        </div>
    </q-page>
</template>
