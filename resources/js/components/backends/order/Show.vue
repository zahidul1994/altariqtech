<script setup>
import { ref, onMounted, computed } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { useOrderStore } from '@/stores/orderStore'
import { useSettingStore } from '@/stores/settingStore'
import moment from 'moment'
import html2canvas from 'html2canvas-pro'
import jsPDF from 'jspdf'

const settingStore = useSettingStore()
const route = useRoute()
const router = useRouter()
const orderStore = useOrderStore()
const isLoading = ref(true)
const isDownloading = ref(false)
const order = ref({})
const invoicePage = ref(null)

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

const downloadPdf = async () => {
  if (!invoicePage.value || isDownloading.value) return
  isDownloading.value = true
  try {
    const el = invoicePage.value
    const canvas = await html2canvas(el, {
      scale: 2,
      useCORS: true,
      allowTaint: true,
      backgroundColor: '#ffffff',
      scrollX: 0,
      scrollY: 0,
      width: el.scrollWidth,
      height: el.scrollHeight,
    })

    const imgData = canvas.toDataURL('image/png')
    const pdf = new jsPDF({ orientation: 'portrait', unit: 'mm', format: 'a4' })

    const pageW = pdf.internal.pageSize.getWidth()
    const pageH = pdf.internal.pageSize.getHeight()
    const imgW = pageW
    const imgH = (canvas.height * pageW) / canvas.width

    let heightLeft = imgH
    let position = 0

    pdf.addImage(imgData, 'PNG', 0, position, imgW, imgH)
    heightLeft -= pageH

    while (heightLeft > 0) {
      position -= pageH
      pdf.addPage()
      pdf.addImage(imgData, 'PNG', 0, position, imgW, imgH)
      heightLeft -= pageH
    }

    const prefix = setting.value.prefix ?? 'INV'
    const invoiceNo = order.value?.invoice_no ?? 'invoice'
    pdf.save(`${prefix}-${invoiceNo}.pdf`)
  } catch (err) {
    console.error('PDF generation failed:', err)
  } finally {
    isDownloading.value = false
  }
}
</script>

<template>
  <div>
    <!-- Toolbar (hidden on print) -->
    <div class="toolbar no-print">
      <button @click="router.back()" class="btn btn-outline-secondary btn-sm px-3">
        <i class="fas fa-arrow-left me-1"></i> Back
      </button>
      <div class="d-flex gap-2">
        <button
          @click="downloadPdf"
          class="btn btn-success btn-sm px-3"
          :disabled="isDownloading || isLoading"
        >
          <span v-if="isDownloading">
            <span class="spinner-border spinner-border-sm me-1" role="status"></span>
            Generating...
          </span>
          <span v-else>
            <i class="fas fa-file-pdf me-1"></i> Download PDF
          </span>
        </button>
        <button @click="printInvoice" class="btn btn-primary btn-sm px-3">
          <i class="fas fa-print me-1"></i> Print Invoice
        </button>
      </div>
    </div>

    <!-- Loading -->
    <div v-if="isLoading" class="text-center py-5">
      <div class="spinner-border text-primary" role="status"></div>
      <p class="text-muted mt-2">Loading invoice...</p>
    </div>

    <div v-else class="a4-wrap">
      <div class="a4-page" ref="invoicePage">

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
              {{ order?.customer?.name }}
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

          <!-- Service Info -->
          <div class="bill-col" v-if="order?.service">
            <p class="info-label">SERVICE</p>
            <div v-if="order.service.photo" class="mb-2">
              <img :src="order.service.photo" :alt="order.service.service_name" style="max-height:50px;max-width:120px;object-fit:contain;border-radius:6px;">
            </div>
            <p class="info-line fw-bold">{{ order?.service?.service_name }}</p>
            <p class="info-line" v-if="order?.service?.minimum_price">
              <i class="fas fa-tag me-1 text-muted"></i>
              Min. Price: {{ setting.currency_icon }} {{ fmt(order.service.minimum_price) }}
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
  /* ─── Hide UI chrome ─── */
  .no-print,
  nav, aside, header, footer,
  .sidebar, .navbar, .main-sidebar,
  .topbar, #sidebar, #app > *:not(.a4-wrap) {
    display: none !important;
  }

  /* ─── Page setup ─── */
  @page {
    size: A4 portrait;
    margin: 12mm 14mm;
  }

  html, body {
    margin: 0 !important;
    padding: 0 !important;
    background: #fff !important;
    -webkit-print-color-adjust: exact !important;
    print-color-adjust: exact !important;
    color-adjust: exact !important;
  }

  /* ─── Wrapper & Page ─── */
  .a4-wrap {
    background: #fff !important;
    padding: 0 !important;
    margin: 0 !important;
    min-height: unset !important;
  }

  .a4-page {
    box-shadow: none !important;
    width: 100% !important;
    min-height: unset !important;
    padding: 0 !important;
    margin: 0 !important;
    font-family: 'Segoe UI', Arial, Helvetica, sans-serif !important;
    font-size: 11.5pt !important;
    color: #1a1a2e !important;
  }

  /* ─── Header accent bar ─── */
  .inv-header {
    display: flex !important;
    justify-content: space-between !important;
    align-items: flex-start !important;
    padding: 14pt 0 12pt 0 !important;
    border-top: 5pt solid #2d6a9f !important;
    border-bottom: 1.5pt solid #2d6a9f !important;
    margin-bottom: 12pt !important;
  }

  .company-logo {
    max-height: 56pt !important;
    max-width: 160pt !important;
  }

  .company-name {
    font-size: 16pt !important;
    font-weight: 900 !important;
    color: #1a1a2e !important;
    margin: 0 0 3pt 0 !important;
  }

  .company-info {
    font-size: 9pt !important;
    color: #4a4a6a !important;
    margin: 1.5pt 0 !important;
    line-height: 1.5 !important;
  }

  /* ─── Invoice title ─── */
  .inv-title {
    font-size: 26pt !important;
    font-weight: 900 !important;
    letter-spacing: 5pt !important;
    color: #2d6a9f !important;
    margin: 0 0 5pt 0 !important;
  }

  .print-headline {
    font-size: 8.5pt !important;
    color: #6a6a8a !important;
    margin: 0 0 8pt 0 !important;
  }

  /* ─── Status badge ─── */
  .inv-badge {
    display: inline-block !important;
    padding: 3pt 12pt !important;
    border-radius: 20pt !important;
    font-size: 8.5pt !important;
    font-weight: 800 !important;
    letter-spacing: 1pt !important;
    border: 1.5pt solid currentColor !important;
  }
  .badge-paid    { background: #d1fae5 !important; color: #065f46 !important; }
  .badge-due     { background: #fee2e2 !important; color: #991b1b !important; }
  .badge-partial { background: #fef3c7 !important; color: #92400e !important; }

  /* ─── Divider ─── */
  .h-divider {
    border: none !important;
    border-top: 1pt solid #c8d8e8 !important;
    margin: 10pt 0 !important;
  }

  /* ─── Info section (Bill To / Service / Meta) ─── */
  .info-section {
    display: flex !important;
    justify-content: space-between !important;
    gap: 12pt !important;
    margin-bottom: 8pt !important;
  }

  .bill-col { flex: 1 !important; }
  .meta-col { flex: 1.2 !important; text-align: right !important; }

  .info-label {
    font-size: 7.5pt !important;
    font-weight: 800 !important;
    letter-spacing: 1.5pt !important;
    color: #2d6a9f !important;
    margin: 0 0 5pt 0 !important;
    text-transform: uppercase !important;
    border-bottom: 1pt solid #c8d8e8 !important;
    padding-bottom: 3pt !important;
  }

  .info-line {
    margin: 0 !important;
    font-size: 10pt !important;
    line-height: 1.8 !important;
    color: #1a1a2e !important;
  }

  /* ─── Meta table ─── */
  .meta-table { border-collapse: collapse !important; margin-left: auto !important; }
  .meta-table td { padding: 2.5pt 5pt !important; font-size: 10pt !important; vertical-align: top !important; }
  .ml {
    color: #4a4a6a !important;
    text-align: left !important;
    padding-right: 16pt !important;
    white-space: nowrap !important;
  }
  .mv {
    color: #1a1a2e !important;
    text-align: right !important;
    white-space: nowrap !important;
    font-weight: 600 !important;
  }

  /* ─── Items table ─── */
  .items-table {
    width: 100% !important;
    border-collapse: collapse !important;
    margin-top: 6pt !important;
  }

  .items-table thead tr {
    background: #2d6a9f !important;
    border: none !important;
  }

  .items-table th {
    font-size: 9pt !important;
    font-weight: 700 !important;
    letter-spacing: 0.5pt !important;
    color: #ffffff !important;
    padding: 8pt 7pt !important;
    text-align: left !important;
  }

  .items-table td {
    padding: 7pt 7pt !important;
    vertical-align: top !important;
    font-size: 10.5pt !important;
    border-bottom: 0.5pt solid #dce8f5 !important;
    color: #1a1a2e !important;
  }

  .items-table tbody tr:nth-child(even) td {
    background: #f5f9ff !important;
  }

  /* ─── Totals ─── */
  .totals-section {
    display: flex !important;
    justify-content: flex-end !important;
    margin-top: 8pt !important;
  }

  .totals-table { border-collapse: collapse !important; min-width: 240pt !important; }
  .totals-table td { padding: 5pt 7pt !important; font-size: 11pt !important; }
  .tl { color: #4a4a6a !important; text-align: left !important; padding-right: 24pt !important; }
  .tv { color: #1a1a2e !important; text-align: right !important; font-weight: 600 !important; }

  .total-row td {
    background: #2d6a9f !important;
    color: #ffffff !important;
    font-size: 12.5pt !important;
    font-weight: 800 !important;
    padding: 8pt 7pt !important;
    border: none !important;
  }

  /* ─── Notes ─── */
  .notes-section {
    margin-top: 14pt !important;
    padding: 10pt 12pt !important;
    background: #f0f7ff !important;
    border-radius: 5pt !important;
    border-left: 4pt solid #2d6a9f !important;
    page-break-inside: avoid !important;
  }

  .print-notes {
    margin-top: 10pt !important;
    padding: 8pt 12pt !important;
    background: #fffbeb !important;
    border-radius: 5pt !important;
    border-left: 4pt solid #f59e0b !important;
    page-break-inside: avoid !important;
  }

  .print-note-line {
    margin: 0 !important;
    font-size: 9.5pt !important;
    color: #7a5000 !important;
    line-height: 1.8 !important;
  }

  /* ─── Signature line ─── */
  .inv-footer::before {
    content: '' !important;
    display: block !important;
    margin: 0 auto 16pt auto !important;
    width: 60% !important;
  }

  /* ─── Footer ─── */
  .inv-footer {
    text-align: center !important;
    margin-top: 24pt !important;
    color: #4a4a6a !important;
    font-size: 9pt !important;
    border-top: 2pt solid #2d6a9f !important;
    padding-top: 10pt !important;
    line-height: 1.8 !important;
    background: transparent !important;
  }

  /* ─── Color helpers ─── */
  .text-success { color: #065f46 !important; }
  .text-danger  { color: #991b1b !important; }
  .text-warning { color: #92400e !important; }
  .text-muted   { color: #6a6a8a !important; }
  .fw-bold, .fw-semibold { font-weight: 700 !important; }

  /* ─── Page breaks ─── */
  .items-table { page-break-inside: auto !important; }
  .items-table tr { page-break-inside: avoid !important; }
}
</style>