<?php

namespace App\Http\Controllers\Employee;

use App\Model\StoreItem;
use App\Model\RoomBooking;
use App\Model\Order;
use App\Model\Food;
use App\Model\OrderBill;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use App\Rules\ExistsInStoreOrFoods;
use Carbon\Carbon;

class StoreCounterController extends Controller
{
    public function store_counter()
    {
        return view('employee.store.view');
    }

    public function store_counter_api()
    {
        // Fetch room bookings with related room and room type
        $roombookings = RoomBooking::with('room.room_type')->get();

        $restoitems = DB::table('store_categories')
            ->join('foods', 'store_categories.id', '=', 'foods.category_id')
            ->select(
                'store_categories.category',
                'store_categories.subcategory',
                'foods.name',
                'foods.price',
                'foods.category_id',
                DB::raw("LPAD(foods.id, 3, '0') as resto_id") // Using LPAD to add leading zeros
            )
            ->get();

        // Fetch store items with inventory and category details
        $storeitems = DB::table('store_categories')->join('store_items', 'store_categories.id', '=', 'store_items.category_id')
            ->select(
                'store_categories.category',
                'store_categories.subcategory',
                'store_items.*',
                'store_item_inventory.total_in',
                'store_item_inventory.total_out',
                'store_item_inventory.id as store_inv_id'
            )
            ->leftjoin('store_item_inventory', 'store_items.id', '=', 'store_item_inventory.store_item_id')
            ->get();

        $mergedItems = $restoitems->merge($storeitems);

        // dd( $mergedItems);

        // Return the combined items along with room bookings in the JSON response
        return response()->json(['storeitems' => $mergedItems, 'roombookings' => $roombookings], 200); // then we just create tab for this restoitems and display like we are joining the restoitems in display 
    }

    public function save_order(Request $request)
    {
        $userId = auth()->user()->id;

        $validated = $request->validate([
            'room_booking_id' => 'required|exists:room_bookings,id',
            'orders' => 'required|array',
            'orders.*.order_qty' => 'required|integer|min:1'
        ]);
    
        foreach ($validated['orders'] as $order) {
            // Check if an order with the same store_item_id and status = 0 exists for this room_booking_id
            $existingOrder = Order::where('employee_id', $userId)
                                  ->where('room_booking_id', $validated['room_booking_id'])
                                  ->where('store_item_id', $order['store_item_id'])
                                  ->where('status', 0) // Assuming status 0 means it's not processed yet
                                  ->first();
    
            if ($existingOrder) {
                // If an existing order is found, increment the order_qty
                $existingOrder->order_qty += $order['order_qty'];
                $existingOrder->save();
            } else {
                // Otherwise, create a new order
                Order::create([
                    'employee_id' => $userId,
                    'room_booking_id' => $validated['room_booking_id'],
                    'store_item_id' => $order['store_item_id'],
                    'order_qty' => $order['order_qty']
                ]);
            }
        }
    
        return response()->json(['message' => 'Order saved successfully!']);
    }
    
    public function getTotalOrders(Request $request)
    {
        $today = Carbon::today();
        $roomBookingId = $request->input('room_booking_id');

        if ($roomBookingId) {
            // Query to get total orders count based on room booking ID and creation date
            $totalOrders = Order::where('room_booking_id', $roomBookingId)
                // ->whereDate('created_at', $today)
                ->where('status', 0)
                ->orderBy('id', 'desc')
                ->count();
        }

        // Return JSON response with total orders count
        return response()->json(['total_orders' => $totalOrders]);
    }

    // Controller method to fetch orders grouped by product name
    public function getOrdersByRoomBooking(Request $request)
    {
        $roomBookingId = $request->input('room_booking_id');

        $orders = Order::where('room_booking_id', $roomBookingId)
            ->leftJoin('store_items', 'orders.store_item_id', '=', 'store_items.id')
            ->leftJoin('foods', function ($join) {
                $join->on(DB::raw("LPAD(foods.id, 3, '0')"), '=', 'orders.store_item_id');
            })
            ->select('orders.id', 'orders.created_at', 'orders.order_qty', 'store_items.name as store_item_name', 'store_items.price as store_item_price', 'foods.name as food_name', 'foods.price as food_price')
            ->where('orders.status', 0)
            ->get();

        // Initialize an array to store grouped orders and calculate grand total
        $groupedOrders = [];
        $grandTotal = 0;
        $totalQty = 0;

        // Group orders by product name and calculate total quantity and total price
        foreach ($orders as $order) {
            $productName = $order->store_item_name != null ? $order->store_item_name : $order->food_name;
            $totalPrice = $order->store_item_price != null ? $order->store_item_price : $order->food_price * $order->order_qty;

            // Check if the product name already exists in $groupedOrders
            if (!isset($groupedOrders[$productName])) {
                // If not exists, initialize the array for that product name
                $groupedOrders[$productName] = [
                    'id' => $order->id,
                    'productName' => $productName,
                    'quantity' => 0,
                    'totalPrice' => 0
                ];
            }

            // Increment quantity and totalPrice for the product
            $groupedOrders[$productName]['quantity'] += $order->order_qty;
            $groupedOrders[$productName]['totalPrice'] += $totalPrice;
            $grandTotal += $totalPrice; // Add to grand total
            $totalQty += $order->order_qty;
        }

        // Format totalPrice to 2 decimal places for each product
        foreach ($groupedOrders as &$product) {
            $product['totalPrice'] = number_format($product['totalPrice'], 2);
        }

        // Reset the reference to avoid accidental modification later
        unset($product);


        // dd($grandTotal);

        // Format the response as JSON and return, including the grand total
        return response()->json([
            'orders' => array_values($groupedOrders),
            'grandTotal' => number_format($grandTotal, 2),
            'totalQty' => $totalQty
        ]);
    }

    public function processOrder(Request $request)
    {
        // Validate the incoming request data
        $validatedData = $request->validate([
            'order_ids' => 'required|array',
            'order_ids.*' => 'integer',
            'room_booking_id' => 'required|integer',
            'grand_total' => 'required', 
            'total_item' => 'required|integer',
        ]);

        try {
            // Begin a transaction
            DB::beginTransaction();

            // Retrieve the orders using the provided IDs
            $orders = Order::whereIn('id', $validatedData['order_ids'])
                ->where('room_booking_id', $validatedData['room_booking_id'])
                ->where('status', 0) // Assuming 0 is the status for unprocessed orders
                ->get();

            // Check if all orders were found
            if ($orders->count() !== count($validatedData['order_ids'])) {
                Log::warning('Some orders could not be found or have already been processed.', [
                    'order_ids' => $validatedData['order_ids'],
                    'room_booking_id' => $validatedData['room_booking_id']
                ]);
                return response()->json(['error' => 'Some orders could not be found or have already been processed.'], 404);
            }

            // Process each order
            foreach ($orders as $order) {
                $order->status = 1;
                $order->processed_at = now();
                $order->save();
            }

            // Insert the order bill
            $orderBill = OrderBill::create([
                'order_ids' => implode(',', $validatedData['order_ids']), 
                'employee_id' => auth()->user()->id,
                'room_booking_id' => $validatedData['room_booking_id'],
                'grand_total' => $validatedData['grand_total'],
                'total_purchase_item' => $validatedData['total_item'],
            ]);

            // Commit the transaction
            DB::commit();

            Log::info('Orders processed and bill created successfully.', [
                'order_ids' => $validatedData['order_ids'],
                'room_booking_id' => $validatedData['room_booking_id'],
                'grand_total' => $validatedData['grand_total'],
                'total_item' => $validatedData['total_item'],
                'order_bill_id' => $orderBill->id,
            ]);

            // Return a success response
            return response()->json(['message' => 'Orders processed and bill created successfully.'], 200);
        } catch (\Exception $e) {
            // Rollback the transaction on error
            DB::rollBack();

            // Log the error for debugging
            Log::error('Error processing orders: ' . $e->getMessage(), [
                'order_ids' => $validatedData['order_ids'],
                'room_booking_id' => $validatedData['room_booking_id'],
                'grand_total' => $validatedData['grand_total'],
                'total_item' => $validatedData['total_item']
            ]);

            // Return an error response
            return response()->json(['error' => 'Failed to process orders and create bill. Please try again.'], 500);
        }
    }
}
