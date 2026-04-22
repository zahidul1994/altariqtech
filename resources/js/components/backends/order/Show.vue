<script setup>
import { ref, onMounted, computed } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { useOrderStore } from '@/stores/orderStore'
import { useSettingStore } from '@/stores/settingStore'
import moment from 'moment'

const settingStore = useSettingStore()
const route = useRoute()
const router = useRouter()
const orderStore = useOrderStore()
const isLoading = ref(true)
const order = ref({})

const setting = computed(() => settingStore.setting ?? {})

onMounted(async () => {
  await Promise.all([
    settingStore.getBackendSetting(),
    orderStore.showOrder(route.params.id)
  ])
  order.value = orderStore.order
  isLoading.value = false
})

const fmtDate = (d) => d ? moment(d).format('MMM DD, YYYY') : '-'
const printInvoice = () => window.print()
const fmt = (val) => parseFloat(val ?? 0).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 })
</script>

<template>
  <div>
    <!-- Toolbar (hidden on print) -->
    <div class="toolbar no-print">
      <button @click="router.back()" class="btn btn-outline-secondary btn-sm px-3">
        <i class="fas fa-arrow-left me-1"></i> Back
      </button>
      <button @click="printInvoice" class="btn btn-primary btn-sm px-3">
        <i class="fas fa-print me-1"></i> Print Invoice
      </button>
    </div>

    <!-- Loading -->
    <div v-if="isLoading" class="text-center py-5">
      <div class="spinner-border text-primary" role="status"></div>
      <p class="text-muted mt-2">Loading invoice...</p>
    </div>

    <div v-else class="a4-wrap">
      <div class="a4-page">

        <!-- ── Header ── -->
        <div class="inv-header">
          <div class="inv-logo-section">
            <img
              v-if="setting.printing_logo"
              :src="`/storage/${setting.printing_logo}`"
              :alt="setting.company_name"
              class="company-logo mb-2"
            />
            <h2 class="company-name">{{ setting.company_name }}</h2>
            <p class="company-info" v-if="setting.address">
              <i class="fas fa-map-marker-alt me-1"></i> {{ setting.address }}
            </p>
            <p class="company-info" v-if="setting.phone">
              <i class="fas fa-phone me-1"></i> {{ setting.phone }}
            </p>
            <p class="company-info" v-if="setting.email">
              <i class="fas fa-envelope me-1"></i> {{ setting.email }}
            </p>
            <p class="company-info" v-if="setting.bin_number">
              BIN: {{ setting.bin_number }}
            </p>
            <p class="company-info" v-if="setting.vat_number">
              VAT: {{ setting.vat_number }}
            </p>
          </div>
          <div class="inv-title-section">
            <h1 class="inv-title">INVOICE</h1>
            <p class="print-headline" v-if="setting.print_headline">
              {{ setting.print_headline }}
            </p>
            <div class="inv-badge" :class="{
              'badge-paid': order?.payment_status === 'Paid',
              'badge-due': order?.payment_status === 'Due',
              'badge-partial': order?.payment_status === 'Partial'
            }">
              <i class="fas fa-circle me-1" style="font-size:7px;vertical-align:middle;"></i>
              {{ order?.payment_status }}
            </div>
          </div>
        </div>

        <div class="h-divider"></div>

        <!-- ── Bill To + Meta ── -->
        <div class="info-section">
          <div class="bill-col">
            <p class="info-label">BILL TO</p>
            <p class="info-line fw-bold">{{ order?.customer?.name }}</p>
            <p class="info-line">
              <i class="fas fa-id-badge me-1 text-muted"></i>
              {{ order?.customer?.username }}
            </p>
            <p class="info-line">
              <i class="fas fa-phone me-1 text-muted"></i>
              {{ order?.customer?.hide_number == 1 ? '*** hidden ***' : order?.customer?.phone }}
            </p>
            <p class="info-line">
              <i class="fas fa-envelope me-1 text-muted"></i>
              {{ order?.customer?.email }}
            </p>
            <p class="info-line" v-if="order?.working_address?.city || order?.working_address?.address">
              <i class="fas fa-map-marker-alt me-1 text-muted"></i>
              {{ order?.working_address?.city }}
              {{ order?.working_address?.address ? ', ' + order.working_address.address : '' }}
            </p>
          </div>

          <div class="bill-col">
            <p class="info-label">CREATED BY</p>
            <p class="info-line fw-bold">{{ order?.user?.name }}</p>
            <p class="info-line">
              <i class="fas fa-id-badge me-1 text-muted"></i>
              {{ order?.user?.username }}
            </p>
            <p class="info-line">
              <i class="fas fa-phone me-1 text-muted"></i>
              {{ order?.user?.phone }}
            </p>
            <p class="info-line">
              <i class="fas fa-envelope me-1 text-muted"></i>
              {{ order?.user?.email }}
            </p>
          </div>

          <div class="meta-col">
            <table class="meta-table">
              <tr>
                <td class="ml">Invoice #</td>
                <td class="mv"><strong>{{ setting.prefix }}-{{ order?.invoice_no }}</strong></td>
              </tr>
              <tr>
                <td class="ml">Invoice Date</td>
                <td class="mv">{{ fmtDate(order?.date) }}</td>
              </tr>
              <tr>
                <td class="ml">Payment Method</td>
                <td class="mv">{{ order?.payment_method }}</td>
              </tr>
              <tr v-if="order?.payment_details?.bank_name">
                <td class="ml">Bank Name</td>
                <td class="mv">{{ order?.payment_details?.bank_name }}</td>
              </tr>
              <tr v-if="order?.payment_details?.transaction_id">
                <td class="ml">Transaction ID</td>
                <td class="mv">{{ order?.payment_details?.transaction_id }}</td>
              </tr>
              <tr>
                <td class="ml">Total Days</td>
                <td class="mv">{{ order?.total_days ?? 0 }}</td>
              </tr>
              <tr>
                <td class="ml">Status</td>
                <td class="mv">
                  <span :class="order?.status == 1 ? 'text-success fw-bold' : 'text-danger fw-bold'">
                    {{ order?.status == 1 ? 'Active' : 'Inactive' }}
                  </span>
                </td>
              </tr>
              <tr>
                <td class="ml">Payment Status</td>
                <td class="mv">
                  <span :class="{
                    'text-success fw-bold': order?.payment_status === 'Paid',
                    'text-danger fw-bold': order?.payment_status === 'Due',
                    'text-warning fw-bold': order?.payment_status === 'Partial',
                  }">{{ order?.payment_status }}</span>
                </td>
              </tr>
              <tr>
                <td class="ml">Currency</td>
                <td class="mv">{{ setting.currency_icon }} {{ setting.currency_name }}</td>
              </tr>
            </table>
          </div>
        </div>

        <div class="h-divider"></div>

        <!-- ── Items Table ── -->
        <table class="items-table" v-if="order?.items?.length">
          <thead>
            <tr>
              <th>#</th>
              <th>Description</th>
              <th class="text-end">Qty</th>
              <th class="text-end">Unit Price ({{ setting.currency_icon }})</th>
              <th class="text-end">Total ({{ setting.currency_icon }})</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="(item, i) in order?.items" :key="i">
              <td>{{ i + 1 }}</td>
              <td>{{ item?.product?.name ?? item?.name }}</td>
              <td class="text-end">{{ item?.quantity }}</td>
              <td class="text-end">{{ setting.currency_icon }} {{ fmt(item?.price) }}</td>
              <td class="text-end">{{ setting.currency_icon }} {{ fmt(item?.total) }}</td>
            </tr>
          </tbody>
        </table>

        <div class="h-divider"></div>

        <!-- ── Totals ── -->
        <div class="totals-section">
          <table class="totals-table">
            <tr>
              <td class="tl">Sub Total</td>
              <td class="tv">{{ setting.currency_icon }} {{ fmt(order?.sub_total) }}</td>
            </tr>
            <tr v-if="order?.discount > 0">
              <td class="tl">Discount</td>
              <td class="tv text-danger">- {{ setting.currency_icon }} {{ fmt(order?.discount) }}</td>
            </tr>
            <tr class="total-row">
              <td class="tl"><strong>Grand Total</strong></td>
              <td class="tv"><strong>{{ setting.currency_icon }} {{ fmt(order?.grand_total) }}</strong></td>
            </tr>
            <tr v-if="order?.paid > 0">
              <td class="tl text-success">Paid Amount</td>
              <td class="tv text-success">{{ setting.currency_icon }} {{ fmt(order?.paid) }}</td>
            </tr>
            <tr v-if="order?.due > 0">
              <td class="tl text-danger"><strong>Due Amount</strong></td>
              <td class="tv text-danger"><strong>{{ setting.currency_icon }} {{ fmt(order?.due) }}</strong></td>
            </tr>
          </table>
        </div>

        <!-- ── Notes ── -->
        <div class="notes-section" v-if="order?.note">
          <p class="info-label">NOTES</p>
          <p class="info-line">{{ order?.note }}</p>
        </div>

        <!-- ── Print Notes from Setting ── -->
        <div class="print-notes" v-if="setting.print_first_note || setting.print_second_note">
          <p v-if="setting.print_first_note" class="print-note-line">
            <i class="fas fa-info-circle me-1"></i> {{ setting.print_first_note }}
          </p>
          <p v-if="setting.print_second_note" class="print-note-line">
            <i class="fas fa-check-circle me-1"></i> {{ setting.print_second_note }}
          </p>
        </div>

        <!-- ── Footer ── -->
        <div class="inv-footer">
          <p class="fw-semibold">{{ setting.print_message }}</p>
          <p>{{ setting.footer_information }}</p>
          <p class="text-muted" style="font-size:11px;">
            Generated on {{ fmtDate(order?.created_at) }}
          </p>
        </div>

      </div>
    </div>
  </div>
</template>

<style scoped>
.toolbar {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 16px;
  padding: 0 4px;
}

.a4-wrap {
  background: #e5e7eb;
  padding: 30px 20px;
  min-height: 100vh;
}

.a4-page {
  background: #ffffff;
  width: 794px;
  min-height: 1123px;
  margin: 0 auto;
  padding: 48px;
  box-shadow: 0 4px 32px rgba(0, 0, 0, 0.15);
  font-family: Arial, Helvetica, sans-serif;
  font-size: 13px;
  color: #1b1f23;
  box-sizing: border-box;
}

.company-logo {
  max-height: 60px;
  max-width: 180px;
  object-fit: contain;
  display: block;
}

.company-name {
  font-size: 22px;
  font-weight: 800;
  color: #1b1f23;
  margin: 0 0 4px 0;
}

.company-info {
  font-size: 12px;
  color: #57606a;
  margin: 2px 0;
  line-height: 1.6;
}

.inv-title-section { text-align: right; }

.inv-title {
  font-size: 34px;
  font-weight: 800;
  letter-spacing: 5px;
  color: #1b1f23;
  margin: 0 0 6px 0;
}

.print-headline {
  font-size: 12px;
  color: #57606a;
  margin: 0 0 10px 0;
}

.inv-badge {
  display: inline-block;
  padding: 5px 16px;
  border-radius: 20px;
  font-size: 11px;
  font-weight: 700;
  letter-spacing: 1px;
}

.badge-paid    { background: #d1fae5; color: #065f46; }
.badge-due     { background: #fee2e2; color: #991b1b; }
.badge-partial { background: #fef3c7; color: #92400e; }

.h-divider { border-top: 1px solid #d0d7de; margin: 20px 0; }

.info-section {
  display: flex;
  justify-content: space-between;
  gap: 16px;
  margin-bottom: 10px;
}

.bill-col { flex: 1; }
.meta-col { flex: 1.2; text-align: right; }

.info-label {
  font-size: 10px;
  font-weight: 700;
  letter-spacing: 1.5px;
  color: #57606a;
  margin: 0 0 8px 0;
  text-transform: uppercase;
}

.info-line {
  margin: 0;
  font-size: 12.5px;
  line-height: 1.9;
  color: #24292f;
}

.meta-table { margin-left: auto; border-collapse: collapse; }
.meta-table td { padding: 3px 6px; font-size: 12.5px; vertical-align: top; }
.ml { color: #57606a; text-align: left; padding-right: 20px; white-space: nowrap; }
.mv { color: #1b1f23; text-align: right; white-space: nowrap; }

.items-table { width: 100%; border-collapse: collapse; }
.items-table thead tr {
  border-top: 2px solid #d0d7de;
  border-bottom: 2px solid #d0d7de;
  background: #f8fafc;
}
.items-table th {
  font-size: 11px;
  font-weight: 700;
  letter-spacing: 0.5px;
  color: #57606a;
  padding: 10px 8px;
  text-align: left;
}
.items-table td {
  padding: 10px 8px;
  vertical-align: top;
  font-size: 12.5px;
  border-bottom: 1px solid #f1f5f9;
}

.totals-section { display: flex; justify-content: flex-end; margin-top: 10px; }
.totals-table { border-collapse: collapse; min-width: 280px; }
.totals-table td { padding: 6px 8px; font-size: 13px; }
.tl { color: #57606a; text-align: left; padding-right: 28px; }
.tv { color: #1b1f23; text-align: right; }
.total-row td {
  border-top: 2px solid #d0d7de;
  border-bottom: 2px solid #d0d7de;
  font-size: 15px;
  padding: 10px 8px;
  background: #f8fafc;
}

.notes-section {
  margin-top: 24px;
  padding: 14px 16px;
  background: #f8fafc;
  border-radius: 8px;
  border-left: 4px solid #667eea;
}

.print-notes {
  margin-top: 16px;
  padding: 12px 16px;
  background: #fffbeb;
  border-radius: 8px;
  border-left: 4px solid #f59e0b;
}

.print-note-line {
  margin: 0;
  font-size: 12px;
  color: #92400e;
  line-height: 1.8;
}

.inv-footer {
  text-align: center;
  margin-top: 40px;
  color: #57606a;
  font-size: 12px;
  border-top: 1px solid #d0d7de;
  padding-top: 16px;
  line-height: 1.8;
}
</style>

<style>
@media print {
  .no-print { display: none !important; }
  .a4-wrap  { background: white !important; padding: 0 !important; }
  .a4-page  { box-shadow: none !important; width: 100% !important; padding: 20px !important; }
  nav, aside, header, footer, .sidebar,
  .navbar, .main-sidebar { display: none !important; }
}
</style>