<?php

namespace App\Exports;

use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;


class SellerSupportRequestExport implements FromCollection, WithHeadings, WithColumnWidths, WithMapping, WithStyles
{
    /**
    * @return \Illuminate\Support\Collection
    */

    protected $sellerId;
    protected $serviceStatus;


    public function __construct($sellerId, $serviceStatus){
        $this->sellerId = $sellerId;
        $this->serviceStatus = $serviceStatus;
    }


public function collection()
    {
        $query = DB::table('seller_support_center as ssc')
            ->leftJoin('users as seller', 'seller.id', '=', 'ssc.seller_id')
            ->leftJoin('users as resolved_by', 'resolved_by.id', '=', 'ssc.resolved_by')
            ->where('ssc.seller_id', $this->sellerId);

        if(!empty($this->serviceStatus)){
            $query->where('ssc.status', $this->serviceStatus);
        }

        return $query
            ->select(
                DB::raw("CONCAT(seller.first_name, ' ', seller.last_name) as seller_name"),
                DB::raw("CONCAT(resolved_by.first_name, ' ', resolved_by.last_name) as resolved_admin"),
                'ssc.issue',
                'ssc.description',
                'ssc.resolution_note',
                'ssc.status'
            )
            ->orderBy('ssc.created_at', 'desc')
            ->get();
    }

    // Map each row for custom logic
    public function map($row): array
    {
        return [
            $row->seller_name,
            $row->status === 'open' ? 'Pending — not yet resolved' : $row->resolved_admin,
            $row->issue,
            $row->description,
            $row->resolution_note,
            $row->status,
        ];
    }

    // Column headings for Excel
    public function headings(): array
    {
        return [
            'Seller Name',
            'Resolved By',
            'Issue',
            'Description',
            'Resolution Note',
            'Status'
        ];
    }

    // Set column widths
    public function columnWidths(): array
    {
        return [
            'A' => 20, // Seller Name
            'B' => 30, // Resolved By
            'C' => 30, // Issue
            'D' => 50, // Description
            'E' => 50, // Resolution Note
            'F' => 15, // Status
        ];
    }

    // Auto-wrap text for Description and Resolution Note
    public function styles(Worksheet $sheet)
    {
        // Wrap text for columns D (Description) and E (Resolution Note)
        $sheet->getStyle('D:E')->getAlignment()->setWrapText(true);
    }

}
