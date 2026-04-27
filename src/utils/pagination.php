<?php
/**
 * Pagination utility for handling large datasets
 */

class Pagination {
    private $totalItems;
    private $itemsPerPage;
    private $currentPage;
    private $totalPages;
    
    public function __construct($totalItems, $itemsPerPage = 20, $currentPage = 1) {
        $this->totalItems = $totalItems;
        $this->itemsPerPage = $itemsPerPage;
        $this->currentPage = max(1, intval($currentPage));
        $this->totalPages = ceil($totalItems / $itemsPerPage);
        
        // Ensure current page doesn't exceed total pages
        if ($this->currentPage > $this->totalPages && $this->totalPages > 0) {
            $this->currentPage = $this->totalPages;
        }
    }
    
    public function getOffset() {
        return ($this->currentPage - 1) * $this->itemsPerPage;
    }
    
    public function getLimit() {
        return $this->itemsPerPage;
    }
    
    public function getCurrentPage() {
        return $this->currentPage;
    }
    
    public function getTotalPages() {
        return $this->totalPages;
    }
    
    public function getTotalItems() {
        return $this->totalItems;
    }
    
    public function hasNextPage() {
        return $this->currentPage < $this->totalPages;
    }
    
    public function hasPreviousPage() {
        return $this->currentPage > 1;
    }
    
    public function getPageRange() {
        $start = max(1, $this->currentPage - 2);
        $end = min($this->totalPages, $this->currentPage + 2);
        return range($start, $end);
    }
    
    public function renderHTML($baseUrl = '') {
        if ($this->totalPages <= 1) {
            return '';
        }
        
        $html = '<div class="pagination" style="text-align: center; margin-top: 20px;">';
        
        // Previous button
        if ($this->hasPreviousPage()) {
            $html .= '<a href="' . $baseUrl . '?page=' . ($this->currentPage - 1) . '" class="btn btn-secondary" style="margin: 0 5px;">← Previous</a>';
        }
        
        // Page numbers
        foreach ($this->getPageRange() as $page) {
            if ($page == $this->currentPage) {
                $html .= '<span class="btn" style="background: #007bff; margin: 0 5px;">' . $page . '</span>';
            } else {
                $html .= '<a href="' . $baseUrl . '?page=' . $page . '" class="btn btn-secondary" style="margin: 0 5px;">' . $page . '</a>';
            }
        }
        
        // Next button
        if ($this->hasNextPage()) {
            $html .= '<a href="' . $baseUrl . '?page=' . ($this->currentPage + 1) . '" class="btn btn-secondary" style="margin: 0 5px;">Next →</a>';
        }
        
        $html .= '</div>';
        return $html;
    }
}
?>
