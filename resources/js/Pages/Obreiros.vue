<script setup>

import AppLayout from '@/Layouts/AppLayout.vue';

import {useForm } from '@inertiajs/vue3';

defineProps({
    obreiros: Array
})

const form = useForm({
    'nome': '',
    'data_nascimento': '',
    'cargo_eclesiastico': ''
})

</script>

<template>
    <AppLayout title="Dashboard">
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Obreiros
            </h2>
        </template>

        <div class="py-12 space-y-5 m-3">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 m-5">
                <form class="bg-white overflow-hidden shadow-xl rounded-lg p-5 space-y-5 flex flex-col">
                    <label for="nome" class="flex flex-col">Nome:
                        <input type="text" id="nome" v-model="form.nome" class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                    </label>

                    <label for="data_nascimento" class="flex flex-col">Data de Nascimento:
                        <input type="date" id="data_nascimento" v-model="form.data_nascimento" class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                    </label>

                    <select name="cargo_eclesiastico" v-model="form.cargo_eclesiastico" class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                        <option value="">Selecione um cargo</option>
                        <option value="Diácono">Diácono</option>
                        <option value="Obreiro">Obreiro</option>
                    </select>

                    <button type="submit" @click.prevent="form.post('/obreiros/create-obreiro')" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                        Adicionar Obreiro
                    </button>
                </form>
            </div>
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-xl rounded-lg p-2">
                    <table class="table-auto w-full">
                        <thead>
                            <tr>
                                <th>Nome</th>
                                <th>Data de Nascimento</th>
                                <th>Cargo Eclesiástico</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="obreiro in obreiros" :key="obreiro.id">
                                <td class="text-center">{{ obreiro.nome }}</td>
                                <td class="text-center">{{ obreiro.data_nascimento }}</td>
                                <td class="text-center">{{ obreiro.cargo_eclesiastico }}</td>
                                <td class="text-center">
                                    <button @click.prevent="form.delete(`/obreiros/${obreiro.id}`)" class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded">
                                        Deletar
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
