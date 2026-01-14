<?php
// includes/pagination.php

class Pagination {
    private $currentPage;
    private $itemsPerPage;
    private $totalItems;
    private $totalPages;
    
    public function __construct($currentPage = 1, $itemsPerPage = 12) {
        $this->currentPage = max(1, (int)$currentPage);
        $this->itemsPerPage = max(1, (int)$itemsPerPage);
    }
    
    public function getOffset() {
        return ($this->currentPage - 1) * $this->itemsPerPage;
    }
    
    public function getLimit() {
        return $this->itemsPerPage;
    }
    
    public function setTotalItems($totalItems) {
        $this->totalItems = max(0, (int)$totalItems);
        $this->totalPages = ceil($this->totalItems / $this->itemsPerPage);
        $this->currentPage = min($this->currentPage, max(1, $this->totalPages));
    }
    
    public function getCurrentPage() {
        return $this->currentPage;
    }
    
    public function getTotalPages() {
        return $this->totalPages;
    }
    
    public function generatePaginationLinks($baseUrl = 'index.php') {
        if ($this->totalPages <= 1) {
            return '';
        }
        
        $links = '<nav class="pagination-container"><ul class="pagination">';
        
        // Enlace anterior
        if ($this->currentPage > 1) {
            $prevPage = $this->currentPage - 1;
            $links .= '<li class="page-item"><a class="page-link" href="' . $baseUrl . '?page=' . $prevPage . '">&laquo; Anterior</a></li>';
        } else {
            $links .= '<li class="page-item disabled"><span class="page-link">&laquo; Anterior</span></li>';
        }
        
        // Enlaces de páginas
        $startPage = max(1, $this->currentPage - 2);
        $endPage = min($this->totalPages, $this->currentPage + 2);
        
        if ($startPage > 1) {
            $links .= '<li class="page-item"><a class="page-link" href="' . $baseUrl . '?page=1">1</a></li>';
            if ($startPage > 2) {
                $links .= '<li class="page-item disabled"><span class="page-link">...</span></li>';
            }
        }
        
        for ($i = $startPage; $i <= $endPage; $i++) {
            if ($i == $this->currentPage) {
                $links .= '<li class="page-item active"><span class="page-link">' . $i . '</span></li>';
            } else {
                $links .= '<li class="page-item"><a class="page-link" href="' . $baseUrl . '?page=' . $i . '">' . $i . '</a></li>';
            }
        }
        
        if ($endPage < $this->totalPages) {
            if ($endPage < $this->totalPages - 1) {
                $links .= '<li class="page-item disabled"><span class="page-link">...</span></li>';
            }
            $links .= '<li class="page-item"><a class="page-link" href="' . $baseUrl . '?page=' . $this->totalPages . '">' . $this->totalPages . '</a></li>';
        }
        
        // Enlace siguiente
        if ($this->currentPage < $this->totalPages) {
            $nextPage = $this->currentPage + 1;
            $links .= '<li class="page-item"><a class="page-link" href="' . $baseUrl . '?page=' . $nextPage . '">Siguiente &raquo;</a></li>';
        } else {
            $links .= '<li class="page-item disabled"><span class="page-link">Siguiente &raquo;</span></li>';
        }
        
        $links .= '</ul></nav>';
        
        // Información de la página actual
        $links .= '<div class="pagination-info">Página ' . $this->currentPage . ' de ' . $this->totalPages . ' - Mostrando ' . $this->itemsPerPage . ' imágenes por página</div>';
        
        return $links;
    }
}
?>