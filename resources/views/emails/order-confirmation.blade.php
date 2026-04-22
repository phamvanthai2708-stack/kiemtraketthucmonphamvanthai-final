<!DOCTYPE html>
<html>
<head>
    <title>Xác nhận đơn hàng</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333;">
    <div style="max-width: 600px; margin: 0 auto; padding: 20px; border: 1px solid #eee; border-radius: 10px;">
        <h2 style="color: #2a5298; text-align: center;">Cảm ơn bạn đã đặt hàng!</h2>
        <p>Chào <strong>{{ $customer_name }}</strong>,</p>
        <p>Đơn hàng của bạn đã được tiếp nhận và đang trong quá trình xử lý. Dưới đây là thông tin chi tiết:</p>
        
        <table style="width: 100%; border-collapse: collapse; margin-top: 20px;">
            <thead>
                <tr style="background-color: #f8f8f8;">
                    <th style="border: 1px solid #ddd; padding: 10px; text-align: left;">Sản phẩm</th>
                    <th style="border: 1px solid #ddd; padding: 10px; text-align: center;">Số lượng</th>
                    <th style="border: 1px solid #ddd; padding: 10px; text-align: right;">Thành tiền</th>
                </tr>
            </thead>
            <tbody>
                @foreach($cart as $item)
                <tr>
                    <td style="border: 1px solid #ddd; padding: 10px;">{{ $item['name'] }}</td>
                    <td style="border: 1px solid #ddd; padding: 10px; text-align: center;">{{ $item['qty'] }}</td>
                    <td style="border: 1px solid #ddd; padding: 10px; text-align: right;">{{ number_format($item['price']) }} đ</td>
                </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="2" style="border: 1px solid #ddd; padding: 10px; text-align: right; font-weight: bold;">Tổng tiền:</td>
                    <td style="border: 1px solid #ddd; padding: 10px; text-align: right; font-weight: bold; color: #e44d26;">{{ number_format($total_price) }} đ</td>
                </tr>
            </tfoot>
        </table>

        <div style="margin-top: 30px; padding: 15px; background-color: #fdf6f2; border-radius: 5px;">
            <p style="margin: 0;"><strong>Địa chỉ giao hàng:</strong> {{ $address }}</p>
            <p style="margin: 5px 0 0 0;"><strong>Số điện thoại:</strong> {{ $phone }}</p>
        </div>

        <p style="margin-top: 30px; text-align: center; color: #888; font-size: 12px;">
            Đây là email tự động, vui lòng không phản hồi email này.
        </p>
    </div>
</body>
</html>
