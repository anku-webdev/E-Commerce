<div class="flex-1 flex flex-col h-screen">
      <!-- Dashboard Content -->
      <main class="flex-1 overflow-y-auto p-6">

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
          <div class="bg-white p-5 rounded-xl shadow">
            <p class="text-gray-500 text-sm">Total Products</p>
            <h3 class="text-2xl font-bold text-gray-800">120</h3>
          </div>

          <div class="bg-white p-5 rounded-xl shadow">
            <p class="text-gray-500 text-sm">Total Orders</p>
            <h3 class="text-2xl font-bold text-gray-800">56</h3>
          </div>

          <div class="bg-white p-5 rounded-xl shadow">
            <p class="text-gray-500 text-sm">Total Users</p>
            <h3 class="text-2xl font-bold text-gray-800">300</h3>
          </div>
        </div>

        <!-- Recent Orders Table -->
        <div class="bg-white mt-6 p-5 rounded-xl shadow">
          <div class="flex justify-between items-center mb-4">
            <h2 class="text-lg font-semibold text-gray-800">Recent Orders</h2>
            <button class="px-4 py-2 bg-black text-white rounded-lg hover:bg-gray-800 transition">
              View All
            </button>
          </div>

          <div class="overflow-x-auto">
            <table class="w-full text-left">
              <thead>
                <tr class="text-gray-500 border-b">
                  <th class="py-3">Order ID</th>
                  <th class="py-3">Customer</th>
                  <th class="py-3">Status</th>
                  <th class="py-3">Total</th>
                </tr>
              </thead>
              <tbody>
                <tr class="border-b">
                  <td class="py-3">#1001</td>
                  <td class="py-3">Mayank</td>
                  <td class="py-3">
                    <span class="px-3 py-1 rounded-full bg-yellow-100 text-yellow-700 text-sm">
                      Pending
                    </span>
                  </td>
                  <td class="py-3 font-semibold">₹2500</td>
                </tr>

                <tr class="border-b">
                  <td class="py-3">#1002</td>
                  <td class="py-3">Rahul</td>
                  <td class="py-3">
                    <span class="px-3 py-1 rounded-full bg-green-100 text-green-700 text-sm">
                      Delivered
                    </span>
                  </td>
                  <td class="py-3 font-semibold">₹1800</td>
                </tr>

                <tr>
                  <td class="py-3">#1003</td>
                  <td class="py-3">Aman</td>
                  <td class="py-3">
                    <span class="px-3 py-1 rounded-full bg-red-100 text-red-700 text-sm">
                      Cancelled
                    </span>
                  </td>
                  <td class="py-3 font-semibold">₹3200</td>
                </tr>
              </tbody>
            </table>
          </div>

        </div>

      </main>