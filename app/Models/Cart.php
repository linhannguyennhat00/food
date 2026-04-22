<?php

namespace App\Models;

class Cart
{
	public $items = null;
	public $totalQty = 0;
	public $totalPrice = 0;
	public $couponCode = null;
    public $couponType = null;
    public $couponValue = 0;
	public $discount = 0;

	public function __construct($oldCart){
		if($oldCart){
			$this->items = $oldCart->items;
			$this->totalQty = $oldCart->totalQty;
			$this->totalPrice = $oldCart->totalPrice;
			$this->couponCode = $oldCart->couponCode;
            $this->couponType = $oldCart->couponType ?? null;
            $this->couponValue = $oldCart->couponValue ?? 0;
			$this->discount = $oldCart->discount;
		}
	}

	public function add($item, $id){
		$price = ($item->promotion_price != 0) ? $item->promotion_price : $item->unit_price;
		$giohang = ['qty'=>0, 'price' => $price, 'item' => $item];
		if($this->items){
			if(array_key_exists($id, $this->items)){
				$giohang = $this->items[$id];
			}
		}
		$giohang['qty']++;
		$giohang['price'] = $price * $giohang['qty'];
		$this->items[$id] = $giohang;
		$this->totalQty++;
		$this->totalPrice += $price;
        $this->recalculateDiscount();
	}
	//xóa 1
	public function reduceByOne($id){
		if(!isset($this->items[$id])) return;
		$item = $this->items[$id]['item'];
		$price = ($item->promotion_price != 0) ? $item->promotion_price : $item->unit_price;
		
		$this->items[$id]['qty']--;
		$this->items[$id]['price'] -= $price;
		$this->totalQty--;
		$this->totalPrice -= $price;
		if($this->items[$id]['qty']<=0){
			unset($this->items[$id]);
		}
        $this->recalculateDiscount();
	}
	//xóa nhiều
	public function removeItem($id){
		$this->totalQty -= $this->items[$id]['qty'];
		$this->totalPrice -= $this->items[$id]['price'];
		unset($this->items[$id]);
        $this->recalculateDiscount();
	}

    public function applyCoupon($code, $type, $value){
        $this->couponCode = $code;
        $this->couponType = $type;
        $this->couponValue = $value;
        $this->recalculateDiscount();
    }

    public function recalculateDiscount(){
        if($this->couponCode){
            if($this->couponType == 'fixed'){
                $this->discount = $this->couponValue;
            } else {
                $this->discount = ($this->totalPrice * $this->couponValue) / 100;
            }
        }
    }

    public function clearCoupon(){
        $this->couponCode = null;
        $this->couponType = null;
        $this->couponValue = 0;
        $this->discount = 0;
    }
}
