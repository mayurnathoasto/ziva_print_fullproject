import { BarChart3 } from "lucide-react";

function ChartPlaceholder({ summary = [] }) {

  return (
    <div className="bg-white border border-[#E2E8F0] rounded-xl p-6 shadow-sm w-full">

      {/* Header */}
      <div className="flex items-center justify-between mb-4">

        <div>
          <h3 className="text-base sm:text-lg font-semibold text-[#334155]">
            Recent Production Output
          </h3>

          <p className="text-sm text-[#64748B]">
            Units printed vs quality pass rate.
          </p>
        </div>

        <span className="text-sm font-medium text-[#0F766E]">
          Live
        </span>

      </div>

      {/* Chart Box */}
      <div className="min-h-56 bg-[#F8FAFC] border border-[#E2E8F0] rounded-lg p-4">
        {summary.length ? (
          <div className="space-y-4">
            {summary.map((item) => (
              <div key={item.label}>
                <div className="mb-2 flex items-center justify-between text-sm">
                  <span className="font-medium text-[#334155]">{item.label}</span>
                  <span className="text-[#64748B]">{item.value}</span>
                </div>
                <div className="h-3 rounded-full bg-[#E2E8F0]">
                  <div
                    className="h-full rounded-full bg-[#9BCBBF]"
                    style={{ width: `${Math.min(item.percentage, 100)}%` }}
                  />
                </div>
              </div>
            ))}
          </div>
        ) : (
          <div className="flex h-48 items-center justify-center text-center">

          <BarChart3
            size={40}
            className="text-[#CBD5E1] mx-auto mb-2"
          />

          <p className="text-sm text-[#94A3B8]">
              No production activity yet
          </p>

        </div>
        )}

      </div>

    </div>
  );
}

export default ChartPlaceholder;
