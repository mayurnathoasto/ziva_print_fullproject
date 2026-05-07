import {
  fetchVendorOrders,
} from './vendorOrders'

const emptyPage = {
  data: [],
  total: 0,
}

function normalizePage(page) {
  return {
    data: Array.isArray(page?.data) ? page.data : [],
    total: Number(page?.total ?? page?.data?.length ?? 0),
  }
}

export async function fetchVendorDashboard() {
  const [pending, accepted, processing, dispatched] = await Promise.all([
    fetchVendorOrders({ assignment_status: 'pending' }).catch(() => emptyPage),
    fetchVendorOrders({ assignment_status: 'accepted' }).catch(() => emptyPage),
    fetchVendorOrders({ order_status: 'processing' }).catch(() => emptyPage),
    fetchVendorOrders({ order_status: 'dispatched' }).catch(() => emptyPage),
  ])

  const pendingPage = normalizePage(pending)
  const acceptedPage = normalizePage(accepted)
  const processingPage = normalizePage(processing)
  const dispatchedPage = normalizePage(dispatched)

  const activeOrders = [
    ...acceptedPage.data,
    ...processingPage.data,
  ]

  const dispatchedValue = dispatchedPage.data.reduce((sum, order) => {
    return sum + Number(order.grand_total || 0)
  }, 0)

  return {
    pending: pendingPage,
    accepted: acceptedPage,
    processing: processingPage,
    dispatched: dispatchedPage,
    activeOrders,
    dispatchedValue,
  }
}
