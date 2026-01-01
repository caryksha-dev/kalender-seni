public function getCategoryColorAttribute()
{
    // PERBAIKAN: Ini harus switch-case di PHP
    switch($this->category) {
        case 'lukisan':
            return '#3498db';
        case 'patung':
            return '#e74c3c';
        case 'fotografi':
            return '#2ecc71';
        case 'digital':
            return '#9b59b6';
        case 'instalasi':
            return '#f39c12';
        default:
            return '#95a5a6';
    }
}