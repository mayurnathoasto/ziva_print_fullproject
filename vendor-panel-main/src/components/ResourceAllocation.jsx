import ResourceCard from './ResourceCard'

function ResourceAllocation({ resources = [] }) {
  const hasResources = resources.length > 0

  return (
    <div className="bg-white border border-[#E2E8F0] rounded-xl p-6 shadow-sm">

      <div className="mb-4">

        <h3 className="text-lg font-semibold text-[#334155]">
          Resource Allocation
        </h3>

        <p className="text-sm text-[#64748B] mt-1">
          Live workload based on assigned vendor orders.
        </p>

      </div>

      {hasResources ? resources.map((resource, idx) => (
        <ResourceCard key={idx} {...resource} />
      )) : (
        <div className="rounded-xl border border-[#E2E8F0] bg-[#F8FAFC] p-4 text-sm text-[#64748B]">
          No live workload data available.
        </div>
      )}

    </div>
  )
}

export default ResourceAllocation
