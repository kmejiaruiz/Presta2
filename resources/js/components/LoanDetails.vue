<script setup lang="ts">
import TheTable from '@/components/TheTable.vue';
import { CURRENCY_FORMAT_OPTIONS } from '@/utils/format';
import { format } from '@formkit/tempo';

interface Props {
    loan: any;
}

defineProps<Props>();
</script>

<template>
    <TheTable is-fixed>
        <template #body>
            <tr>
                <td class="border-r border-gray-200 text-gray-400">Estado</td>
                <td>
                    <span class="badge badge-ghost">
                        {{ loan.status }}
                    </span>
                </td>
            </tr>
            <tr>
                <td class="border-r border-gray-200 text-gray-400">Inicio</td>
                <td>
                    {{ format(loan.start_date, 'short') }}
                </td>
            </tr>
            <tr>
                <td class="border-r border-gray-200 text-gray-400">Fin</td>
                <td>
                    {{ format(loan.end_date, 'short') }}
                </td>
            </tr>
            <tr>
                <td class="border-r border-gray-200 text-gray-400">Frecuencia de cobro</td>
                <td>
                    {{ loan.frequency }}
                </td>
            </tr>
            <tr>
                <td class="border-r border-gray-200 text-gray-400">Monto</td>
                <td>{{ loan.formatted.amount }}</td>
            </tr>
            <tr>
                <td class="border-r border-gray-200 text-gray-400">Interés</td>
                <td>{{ loan.formatted.interest_amount }} ({{ loan.interest_percentage }}%)</td>
            </tr>
            <tr>
                <td class="border-r border-gray-200 text-gray-400">Total a pagar</td>
                <td class="font-bold">{{ loan.formatted.total_amount }}</td>
            </tr>
            <tr>
                <td class="border-r border-gray-200 text-gray-400">Total abonado</td>
                <td class="text-primary font-bold">{{ loan.formatted.balance.paid }}</td>
            </tr>
            <tr>
                <td class="border-r border-gray-200 text-gray-400">Saldo pendiente</td>
                <td class="text-error font-bold">{{ loan.formatted.balance.pending }}</td>
            </tr>
            <tr>
                <td class="border-r border-gray-200 text-gray-400">Abono</td>
                <td>{{ loan.formatted.payment_amount }}</td>
            </tr>
            <tr>
                <td class="border-r border-gray-200 text-gray-400">Cantidad de abonos</td>
                <td>
                    {{ loan.payment_quantity }}
                </td>
            </tr>
            <tr>
                <td class="border-r border-gray-200 text-gray-400">Monto del último abono</td>
                <td>
                    <span v-if="loan.last_payment_amount">
                        {{ loan.formatted.last_payment_amount }}
                    </span>
                    <span v-else> Igual al abono </span>
                </td>
            </tr>
            <tr>
                <td class="border-r border-gray-200 text-gray-400">Abonos vencidos</td>
                <td>{{ loan.expired_payments.count }}</td>
            </tr>
            <tr>
                <td class="border-r border-gray-200 text-gray-400">Monto vencido</td>
                <td>{{ loan.expired_payments.amount.toLocaleString('es-NI', CURRENCY_FORMAT_OPTIONS) }}</td>
            </tr>
        </template>
    </TheTable>
</template>
