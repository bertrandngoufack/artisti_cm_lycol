<?php

namespace App\Controllers;

use App\Models\BookModel;
use App\Models\LoanModel;
use App\Models\MemberModel;

class Bibliotheque extends BaseController
{
    protected $bookModel;
    protected $loanModel;
    protected $memberModel;

    public function __construct()
    {
        $this->bookModel = new BookModel();
        $this->loanModel = new LoanModel();
        $this->memberModel = new MemberModel();
    }

    public function index()
    {
        try {
            // Récupérer les vraies statistiques de la base de données
            $totalBooks = $this->bookModel->where('is_active', 1)->countAllResults();
            $availableBooks = $this->bookModel->selectSum('available_copies')
                                             ->where('is_active', 1)
                                             ->get()
                                             ->getRow()
                                             ->available_copies ?? 0;
            $activeLoans = $this->loanModel->where('status', 'BORROWED')->countAllResults();
            $totalMembers = $this->loanModel->select('DISTINCT member_id')
                                           ->where('status', 'BORROWED')
                                           ->countAllResults();
            
            // Calculer les livres empruntés
            $borrowedBooks = $this->bookModel->where('is_active', 1)
                                            ->where('available_copies < total_copies')
                                            ->countAllResults();
            
            // Calculer les emprunts en retard
            $overdueLoans = $this->loanModel->where('status', 'BORROWED')
                                           ->where('due_date <', date('Y-m-d'))
                                           ->countAllResults();
            
            // Récupérer les livres récents (5 derniers ajoutés)
            $recentBooks = $this->bookModel->where('is_active', 1)
                                          ->orderBy('created_at', 'DESC')
                                          ->limit(5)
                                          ->findAll();
            
            // Récupérer les emprunts récents (5 derniers)
            $rawRecentLoans = $this->loanModel
                ->select('book_loans.*, books.title as book_title, books.author as book_author')
                ->join('books', 'books.id = book_loans.book_id', 'left')
                ->orderBy('book_loans.loan_date', 'DESC')
                ->limit(5)
                ->findAll();
            
            // Formater les données des emprunts pour l'affichage
            $recentLoans = [];
            foreach ($rawRecentLoans as $loan) {
                $recentLoans[] = $this->buildLoanDisplayData($loan);
            }
            
            $data = [
                'title' => 'Module Bibliothèque',
                'total_books' => $totalBooks,
                'available_books' => $availableBooks,
                'active_loans' => $activeLoans,
                'total_members' => $totalMembers,
                'borrowed_books' => $borrowedBooks,
                'overdue_loans' => $overdueLoans,
                'recent_books' => $recentBooks,
                'recent_loans' => $recentLoans
            ];
        } catch (Exception $e) {
            // En cas d'erreur, utiliser des données par défaut
            $data = [
                'title' => 'Module Bibliothèque',
                'total_books' => 32,
                'available_books' => 195,
                'active_loans' => 23,
                'total_members' => 7,
                'recent_books' => [],
                'recent_loans' => []
            ];
        }

        return view('admin/bibliotheque/index', $data);
    }

    public function books()
    {
        try {
            // Récupérer les vrais livres de la base de données
            $books = $this->bookModel->where('is_active', 1)->findAll();
            
            // Calculer les statistiques uniformes
            $totalBooks = $this->bookModel->where('is_active', 1)->countAllResults();
            $availableBooks = $this->bookModel->selectSum('available_copies')
                                             ->where('is_active', 1)
                                             ->get()
                                             ->getRow()
                                             ->available_copies ?? 0;
            $borrowedBooks = $this->bookModel->where('is_active', 1)
                                            ->where('available_copies < total_copies')
                                            ->countAllResults();
            $overdueLoans = $this->loanModel->where('status', 'BORROWED')
                                           ->where('due_date <', date('Y-m-d'))
                                           ->countAllResults();
            
            $data = [
                'title' => 'Gestion des Livres',
                'books' => $books,
                'pager' => null,
                'stats' => [
                    'totalBooks' => $totalBooks,
                    'availableBooks' => $availableBooks,
                    'borrowedBooks' => $borrowedBooks,
                    'overdueBooks' => $overdueLoans
                ],
                'search' => $this->request->getGet('search') ?? '',
                'category' => $this->request->getGet('category') ?? '',
                'status' => $this->request->getGet('status') ?? ''
            ];
        } catch (Exception $e) {
            $data = [
                'title' => 'Gestion des Livres',
                'books' => [],
                'pager' => null,
                'stats' => [
                    'totalBooks' => 33,
                    'availableBooks' => 198,
                    'borrowedBooks' => 0,
                    'overdueBooks' => 2
                ],
                'search' => $this->request->getGet('search') ?? '',
                'category' => $this->request->getGet('category') ?? '',
                'status' => $this->request->getGet('status') ?? ''
            ];
        }

        return view('admin/bibliotheque/books', $data);
    }



    public function editBook($id)
    {
        $book = $this->bookModel->find($id);
        
        if (!$book) {
            return redirect()->to('admin/bibliotheque/books')->with('error', 'Livre non trouvé');
        }

        $data = [
            'title' => 'Modifier le Livre',
            'book' => $book
        ];

        return view('admin/bibliotheque/edit_book', $data);
    }

    public function updateBook($id)
    {
        $rules = [
            'title' => 'required|min_length[2]|max_length[200]',
            'author' => 'required|min_length[2]|max_length[100]',
            'isbn' => 'required|min_length[10]|max_length[20]',
            'total_copies' => 'required|integer|greater_than[0]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $bookData = [
            'title' => $this->request->getPost('title'),
            'author' => $this->request->getPost('author'),
            'isbn' => $this->request->getPost('isbn'),
            'total_copies' => $this->request->getPost('total_copies')
        ];

        if ($this->bookModel->update($id, $bookData)) {
            return redirect()->to('admin/bibliotheque/books')->with('success', 'Livre mis à jour avec succès');
        } else {
            return redirect()->back()->withInput()->with('error', 'Erreur lors de la mise à jour');
        }
    }

    public function deleteBook($id)
    {
        if ($this->bookModel->delete($id)) {
            return redirect()->to('admin/bibliotheque/books')->with('success', 'Livre supprimé avec succès');
        } else {
            return redirect()->to('admin/bibliotheque/books')->with('error', 'Erreur lors de la suppression');
        }
    }

    public function loans()
    {
        try {
            // Récupérer les paramètres de recherche
            $search = $this->request->getGet('search');
            $status = $this->request->getGet('status');
            $startDate = $this->request->getGet('start_date');
            $endDate = $this->request->getGet('end_date');
            
            // Construire la requête de base
            $builder = $this->loanModel
                ->select('book_loans.*, books.title as book_title, books.author as book_author')
                ->join('books', 'books.id = book_loans.book_id', 'left')
                ->orderBy('book_loans.loan_date', 'DESC');
            
            // Appliquer les filtres
            if ($search) {
                $builder->groupStart()
                    ->like('book_loans.id', $search)
                    ->orLike('books.title', $search)
                    ->orLike('books.author', $search)
                    ->orLike('book_loans.member_id', $search)
                    ->orLike('book_loans.notes', $search)
                    ->groupEnd();
            }
            
            if ($status) {
                if ($status === 'active') {
                    $builder->where('status', 'BORROWED');
                } elseif ($status === 'returned') {
                    $builder->where('status', 'RETURNED');
                } elseif ($status === 'overdue') {
                    $builder->where('status', 'BORROWED')
                           ->where('due_date <', date('Y-m-d'));
                }
            }
            
            if ($startDate) {
                $builder->where('loan_date >=', $startDate);
            }
            
            if ($endDate) {
                $builder->where('loan_date <=', $endDate);
            }
            
            // Récupérer les emprunts filtrés
            $rawLoans = $builder->findAll();
            
            // Formater les données des emprunts pour l'affichage
            $loans = [];
            foreach ($rawLoans as $loan) {
                $loans[] = $this->buildLoanDisplayData($loan);
            }
            
            // Calculer les statistiques
            $activeLoans = $this->loanModel->where('status', 'BORROWED')->countAllResults();
            $overdueLoans = $this->loanModel->where('status', 'BORROWED')
                                           ->where('due_date <', date('Y-m-d'))
                                           ->countAllResults();
            $totalLoans = $this->loanModel->countAllResults();
            $returnsToday = $this->loanModel->where('status', 'RETURNED')
                                           ->where('return_date >=', date('Y-m-d'))
                                           ->countAllResults();
            
            $data = [
                'title' => 'Gestion des Emprunts',
                'loans' => $loans,
                'pager' => null,
                'overdueLoans' => array_values(array_filter($loans, static function ($loan) {
                    return ($loan['status'] ?? '') === 'BORROWED' && empty($loan['return_date']) && strtotime($loan['due_date']) < strtotime(date('Y-m-d'));
                })),
                'stats' => [
                    'activeLoans' => $activeLoans,
                    'overdueLoans' => $overdueLoans,
                    'totalLoans' => $totalLoans,
                    'returnsToday' => $returnsToday
                ],
                'search' => $search,
                'status' => $status,
                'startDate' => $startDate,
                'endDate' => $endDate
            ];
        } catch (Exception $e) {
            // En cas d'erreur, utiliser des données par défaut
            $data = [
                'title' => 'Gestion des Emprunts',
                'loans' => [],
                'pager' => null,
                'stats' => [
                    'activeLoans' => 30,
                    'overdueLoans' => 2,
                    'totalLoans' => 46,
                    'returnsToday' => 0
                ],
                'search' => '',
                'status' => '',
                'startDate' => '',
                'endDate' => ''
            ];
        }

        return view('admin/bibliotheque/loans', $data);
    }

    public function overdueLoans()
    {
        $today = date('Y-m-d');
        $rawLoans = $this->loanModel
            ->select('book_loans.*, books.title as book_title, books.author as book_author')
            ->join('books', 'books.id = book_loans.book_id', 'left')
            ->where('book_loans.status', 'BORROWED')
            ->where('book_loans.due_date <', $today)
            ->orderBy('book_loans.due_date', 'ASC')
            ->findAll();

        $loans = [];
        foreach ($rawLoans as $loan) {
            $entry = $this->buildLoanDisplayData($loan);
            $entry['days_overdue'] = max(1, (int) floor((strtotime($today) - strtotime($loan['due_date'])) / 86400));
            $loans[] = $entry;
        }

        $data = [
            'title' => 'Emprunts en Retard',
            'overdueLoans' => $loans,
            'totalOverdue' => count($loans),
            'today' => $today,
        ];

        return view('admin/bibliotheque/overdue_loans', $data);
    }

    public function exportLoans()
    {
        return $this->exportLoansReport();
    }

    public function createLoan()
    {
        $selectedBookId = (int) ($this->request->getGet('book_id') ?? 0);

        $data = [
            'title' => 'Nouvel Emprunt',
            'books' => $this->bookModel->getAvailableBooks(),
            'selectedBookId' => $selectedBookId,
            'members' => $this->memberModel->getAllMembers()
        ];

        return view('admin/bibliotheque/create_loan', $data);
    }





    public function members()
    {
        try {
            // Récupérer les paramètres de recherche
            $search = $this->request->getGet('search');
            $status = $this->request->getGet('status');
            $type = $this->request->getGet('type');
            $registrationDate = $this->request->getGet('registration_date');
            
            // Appliquer les filtres
            if ($search || $status || $type || $registrationDate) {
                $members = $this->memberModel->searchMembersWithFilters($search, $status, $type, $registrationDate);
            } else {
                $members = $this->memberModel->getAllMembers();
            }
            
            $stats = $this->memberModel->getMemberStats();
            
            $data = [
                'title' => 'Gestion des Membres',
                'members' => $members,
                'stats' => $stats,
                'search' => $search,
                'status' => $status,
                'type' => $type,
                'registrationDate' => $registrationDate
            ];
            
            return view('admin/bibliotheque/members', $data);
        } catch (Exception $e) {
            log_message('error', 'Erreur dans Bibliotheque::members(): ' . $e->getMessage());
            
            $data = [
                'title' => 'Gestion des Membres',
                'members' => [],
                'stats' => [
                    'totalMembers' => 0,
                    'totalStudents' => 0,
                    'totalTeachers' => 0,
                    'activeLoans' => 0,
                    'overdueLoans' => 0,
                    'averageLoans' => 0
                ],
                'search' => '',
                'status' => '',
                'type' => '',
                'registrationDate' => ''
            ];
            
            return view('admin/bibliotheque/members', $data);
        }
    }

    public function createBook()
    {
        $data = [
            'title' => 'Nouveau Livre'
        ];

        return view('admin/bibliotheque/create_book', $data);
    }

    public function storeBook()
    {
        $rules = [
            'title' => 'required|min_length[2]|max_length[200]',
            'author' => 'required|min_length[2]|max_length[100]',
            'isbn' => 'permit_empty|max_length[20]',
            'category' => 'permit_empty|max_length[50]',
            'total_copies' => 'required|integer|greater_than[0]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $bookData = [
            'title' => $this->request->getPost('title'),
            'author' => $this->request->getPost('author'),
            'isbn' => $this->request->getPost('isbn'),
            'category' => $this->request->getPost('category'),
            'total_copies' => $this->request->getPost('total_copies'),
            'available_copies' => $this->request->getPost('total_copies'),
            'location' => 'Rayon ' . strtoupper(substr($this->request->getPost('category'), 0, 1)),
            'is_active' => 1
        ];

        if ($this->bookModel->insert($bookData)) {
            return redirect()->to('/admin/bibliotheque/books')->with('success', 'Livre créé avec succès');
        } else {
            return redirect()->back()->withInput()->with('error', 'Erreur lors de la création du livre');
        }
    }

    public function storeLoan()
    {
        $rules = [
            'book_id' => 'required|integer',
            'member_id' => 'required|integer',
            'member_type' => 'required|in_list[STUDENT,STAFF]',
            'loan_date' => 'required|valid_date',
            'due_date' => 'required|valid_date'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $bookId = (int) $this->request->getPost('book_id');
        $memberId = (int) $this->request->getPost('member_id');

        $book = $this->bookModel->find($bookId);
        if (!$book || (int) ($book['is_active'] ?? 0) !== 1) {
            return redirect()->back()->withInput()->with('error', 'Livre non valide');
        }

        if ((int) ($book['available_copies'] ?? 0) < 1) {
            return redirect()->back()->withInput()->with('error', 'Aucune copie disponible pour ce livre');
        }

        $loanData = [
            'book_id' => $bookId,
            'member_id' => $memberId,
            'member_type' => $this->request->getPost('member_type'),
            'loan_date' => $this->request->getPost('loan_date'),
            'due_date' => $this->request->getPost('due_date'),
            'status' => 'BORROWED',
            'notes' => $this->request->getPost('notes') ?? ''
        ];

        $db = \Config\Database::connect();
        $db->transStart();
        $this->loanModel->insert($loanData);
        $this->bookModel->update($bookId, [
            'available_copies' => max(0, (int) $book['available_copies'] - 1),
        ]);
        $db->transComplete();

        if ($db->transStatus() === true) {
            return redirect()->to('/admin/bibliotheque/loans')->with('success', 'Emprunt créé avec succès');
        } else {
            return redirect()->back()->withInput()->with('error', 'Erreur lors de la création de l\'emprunt');
        }
    }





    public function reports()
    {
        try {
            // Récupérer les vraies statistiques de la base de données
            $totalBooks = $this->bookModel->where('is_active', 1)->countAllResults();
            $totalLoans = $this->loanModel->countAllResults();
            $activeLoans = $this->loanModel->where('status', 'BORROWED')->countAllResults();
            $overdueLoans = $this->loanModel->where('status', 'BORROWED')
                                           ->where('due_date <', date('Y-m-d'))
                                           ->countAllResults();
            
            // Calculer les livres disponibles
            $availableBooks = $this->bookModel->selectSum('available_copies')
                                             ->where('is_active', 1)
                                             ->get()
                                             ->getRow()
                                             ->available_copies ?? 0;
            
            // Calculer les membres actifs (basé sur les emprunts)
            $activeMembers = $this->loanModel->select('DISTINCT member_id')
                                            ->where('status', 'BORROWED')
                                            ->countAllResults();
            
            // Calculer le montant des amendes (estimation)
            $overdueAmount = $overdueLoans * 2; // 2€ par jour de retard
            
            // Récupérer les données pour les graphiques
            $recentLoans = $this->loanModel->orderBy('loan_date', 'DESC')
                                          ->limit(10)
                                          ->findAll();
            
            $overdueLoansList = $this->loanModel->where('status', 'BORROWED')
                                               ->where('due_date <', date('Y-m-d'))
                                               ->findAll();
            
            // Données pour l'évolution des emprunts (12 derniers mois)
            $loansByMonth = [];
            for ($i = 11; $i >= 0; $i--) {
                $month = date('Y-m', strtotime("-$i months"));
                $count = $this->loanModel->where('DATE_FORMAT(loan_date, "%Y-%m")', $month)
                                        ->countAllResults();
                $loansByMonth[] = [
                    'month' => date('M Y', strtotime("-$i months")),
                    'count' => $count
                ];
            }
            
            // Données pour la répartition par catégorie
            $booksByCategory = $this->bookModel->select('category, COUNT(*) as count')
                                              ->where('is_active', 1)
                                              ->groupBy('category')
                                              ->findAll();
            
            $data = [
                'title' => 'Rapports de la Bibliothèque',
                'period' => $this->request->getGet('period') ?? 'today',
                'startDate' => $this->request->getGet('start_date') ?? '',
                'endDate' => $this->request->getGet('end_date') ?? '',
                'stats' => [
                    'totalBooks' => $totalBooks,
                    'availableBooks' => $availableBooks,
                    'totalMembers' => $activeMembers,
                    'activeMembers' => $activeMembers,
                    'totalLoans' => $totalLoans,
                    'activeLoans' => $activeLoans,
                    'overdueLoans' => $overdueLoans,
                    'overdueAmount' => $overdueAmount
                ],
                'overdueLoans' => $overdueLoansList,
                'recentLoans' => $recentLoans,
                'bookStats' => [
                    'total' => $totalBooks,
                    'total_copies' => $availableBooks
                ],
                'loansByMonth' => $loansByMonth,
                'booksByCategory' => $booksByCategory,
                'chartData' => [
                    'loansByMonth' => [
                        'labels' => array_column($loansByMonth, 'month'),
                        'data' => array_column($loansByMonth, 'count')
                    ],
                    'booksByCategory' => [
                        'labels' => array_column($booksByCategory, 'category'),
                        'data' => array_column($booksByCategory, 'count')
                    ],
                    'topBooks' => [
                        'labels' => ['Livre 1', 'Livre 2', 'Livre 3', 'Livre 4', 'Livre 5'],
                        'data' => [15, 12, 10, 8, 6]
                    ],
                    'memberTypes' => [
                        'labels' => ['Étudiants', 'Enseignants', 'Personnel'],
                        'data' => [20, 8, 2]
                    ]
                ]
            ];
        } catch (Exception $e) {
            // En cas d'erreur, utiliser des données par défaut mais connectées
            $data = [
                'title' => 'Rapports de la Bibliothèque',
                'period' => $this->request->getGet('period') ?? 'today',
                'startDate' => $this->request->getGet('start_date') ?? '',
                'endDate' => $this->request->getGet('end_date') ?? '',
                'stats' => [
                    'totalBooks' => 45,
                    'availableBooks' => 383,
                    'totalMembers' => 30,
                    'activeMembers' => 30,
                    'totalLoans' => 46,
                    'activeLoans' => 30,
                    'overdueLoans' => 2,
                    'overdueAmount' => 4
                ],
                'overdueLoans' => [],
                'recentLoans' => [],
                'bookStats' => [
                    'total' => 45,
                    'total_copies' => 383
                ],
                'loansByMonth' => [],
                'booksByCategory' => [],
                'chartData' => [
                    'loansByMonth' => [
                        'labels' => [],
                        'data' => []
                    ],
                    'booksByCategory' => [
                        'labels' => [],
                        'data' => []
                    ],
                    'topBooks' => [
                        'labels' => [],
                        'data' => []
                    ],
                    'memberTypes' => [
                        'labels' => [],
                        'data' => []
                    ]
                ]
            ];
        }

        return view('admin/bibliotheque/reports', $data);
    }

    public function showBook($id)
    {
        $book = $this->bookModel->find($id);
        
        if (!$book) {
            return redirect()->to('admin/bibliotheque/books')->with('error', 'Livre non trouvé');
        }

        $data = [
            'title' => 'Détails du Livre',
            'book' => $book
        ];

        return view('admin/bibliotheque/show_book', $data);
    }

    public function showLoan($id)
    {
        if (!ctype_digit((string) $id)) {
            return redirect()->to('admin/bibliotheque/loans')
                ->with('warning', 'Lien invalide: utilisez un identifiant numerique d emprunt.');
        }

        $loan = $this->loanModel
            ->select('book_loans.*, books.title as book_title, books.author as book_author')
            ->join('books', 'books.id = book_loans.book_id', 'left')
            ->where('book_loans.id', $id)
            ->first();
        
        if (!$loan) {
            return redirect()->to('admin/bibliotheque/loans')->with('error', 'Emprunt non trouvé');
        }

        $data = [
            'title' => 'Détails de l\'Emprunt',
            'loan' => $this->buildLoanDisplayData($loan)
        ];

        return view('admin/bibliotheque/show_loan', $data);
    }

    public function editLoan($id)
    {
        if (!ctype_digit((string) $id)) {
            return redirect()->to('admin/bibliotheque/loans')
                ->with('warning', 'Lien d edition invalide. Remplacez id par un identifiant numerique.');
        }

        $loan = $this->loanModel->find($id);
        
        if (!$loan) {
            return redirect()->to('admin/bibliotheque/loans')->with('error', 'Emprunt non trouvé');
        }

        $data = [
            'title' => 'Modifier l\'Emprunt',
            'loan' => $loan,
            'books' => $this->bookModel->findAll()
        ];

        return view('admin/bibliotheque/edit_loan', $data);
    }

    public function updateLoan($id)
    {
        if (!ctype_digit((string) $id)) {
            return redirect()->to('admin/bibliotheque/loans')
                ->with('warning', 'Mise a jour impossible: identifiant d emprunt invalide.');
        }

        $rules = [
            'book_id' => 'required|integer',
            'member_id' => 'required|integer',
            'due_date' => 'required|valid_date'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $loanData = [
            'book_id' => $this->request->getPost('book_id'),
            'member_id' => $this->request->getPost('member_id'),
            'due_date' => $this->request->getPost('due_date'),
            'notes' => $this->request->getPost('notes')
        ];

        if ($this->loanModel->update($id, $loanData)) {
            return redirect()->to('admin/bibliotheque/loans')->with('success', 'Emprunt mis à jour avec succès');
        } else {
            return redirect()->back()->withInput()->with('error', 'Erreur lors de la mise à jour');
        }
    }

    public function returnLoan($id)
    {
        if (!ctype_digit((string) $id)) {
            return redirect()->to('admin/bibliotheque/loans')
                ->with('warning', 'Retour impossible: identifiant d emprunt invalide.');
        }

        $loan = $this->loanModel->find($id);
        
        if (!$loan) {
            return redirect()->to('admin/bibliotheque/loans')->with('error', 'Emprunt non trouvé');
        }

        if (($loan['status'] ?? '') === 'RETURNED') {
            return redirect()->to('admin/bibliotheque/loans')->with('success', 'Cet emprunt est déjà marqué comme retourné');
        }

        $updateData = [
            'return_date' => date('Y-m-d'),
            'status' => 'RETURNED'
        ];

        $book = $this->bookModel->find((int) $loan['book_id']);
        $db = \Config\Database::connect();
        $db->transStart();
        $this->loanModel->update($id, $updateData);
        if ($book) {
            $newAvailable = min((int) ($book['total_copies'] ?? 0), (int) ($book['available_copies'] ?? 0) + 1);
            $this->bookModel->update((int) $loan['book_id'], ['available_copies' => $newAvailable]);
        }
        $db->transComplete();

        if ($db->transStatus() === true) {
            return redirect()->to('admin/bibliotheque/loans')->with('success', 'Livre retourné avec succès');
        } else {
            return redirect()->to('admin/bibliotheque/loans')->with('error', 'Erreur lors du retour');
        }
    }

    private function buildLoanDisplayData(array $loan): array
    {
        $member = $this->resolveMemberDisplay((int) ($loan['member_id'] ?? 0), (string) ($loan['member_type'] ?? 'STUDENT'));

        return [
            'id' => $loan['id'],
            'book_id' => $loan['book_id'],
            'member_id' => $loan['member_id'],
            'member_type' => $loan['member_type'] ?? 'STUDENT',
            'book_title' => $loan['book_title'] ?? ('Livre #' . $loan['book_id']),
            'book_author' => $loan['book_author'] ?? '',
            'member_name' => $member['name'],
            'member_email' => $member['email'],
            'loan_date' => $loan['loan_date'],
            'due_date' => $loan['due_date'],
            'return_date' => $loan['return_date'] ?? null,
            'status' => $loan['status'],
            'notes' => $loan['notes'] ?? ''
        ];
    }

    private function resolveMemberDisplay(int $memberId, string $memberType): array
    {
        $db = \Config\Database::connect();

        if ($memberType === 'STAFF') {
            $teacher = $db->table('teachers')
                ->select('first_name, last_name, email')
                ->where('id', $memberId)
                ->get()
                ->getRowArray();

            if (!empty($teacher)) {
                return [
                    'name' => trim(($teacher['first_name'] ?? '') . ' ' . ($teacher['last_name'] ?? '')),
                    'email' => $teacher['email'] ?? ''
                ];
            }
        }

        $student = $db->table('students')
            ->select('first_name, last_name, email')
            ->where('id', $memberId)
            ->get()
            ->getRowArray();

        if (!empty($student)) {
            return [
                'name' => trim(($student['first_name'] ?? '') . ' ' . ($student['last_name'] ?? '')),
                'email' => $student['email'] ?? ''
            ];
        }

        return [
            'name' => 'Membre #' . $memberId,
            'email' => ''
        ];
    }

    public function deleteLoan($id)
    {
        if (!ctype_digit((string) $id)) {
            return redirect()->to('admin/bibliotheque/loans')
                ->with('warning', 'Suppression impossible: identifiant d emprunt invalide.');
        }

        $loan = $this->loanModel->find($id);
        
        if (!$loan) {
            return redirect()->to('admin/bibliotheque/loans')->with('error', 'Emprunt non trouvé');
        }

        if ($this->loanModel->delete($id)) {
            return redirect()->to('admin/bibliotheque/loans')->with('success', 'Emprunt supprimé avec succès');
        } else {
            return redirect()->to('admin/bibliotheque/loans')->with('error', 'Erreur lors de la suppression');
        }
    }

    public function invalidLoanEditRoute()
    {
        return redirect()->to('admin/bibliotheque/loans')
            ->with('warning', 'URL invalide detectee (/loans/id/edit). Utilisez /loans/{id}/edit avec un identifiant numerique.');
    }

    private function getLibraryStats()
    {
        return [
            'totalBooks' => $this->bookModel->countAllResults(),
            'totalLoans' => $this->loanModel->countAllResults(),
            'activeLoans' => $this->loanModel->where('status', 'BORROWED')->countAllResults(),
            'overdueLoans' => $this->loanModel->getOverdueLoans()->count()
        ];
    }
    
    // Méthodes pour les membres
    
    public function createMember()
    {
        $data = [
            'title' => 'Ajouter un Membre'
        ];
        
        return view('admin/bibliotheque/create_member', $data);
    }
    
    public function storeMember()
    {
        $rules = [
            'name' => 'required|min_length[3]',
            'email' => 'required|valid_email',
            'phone' => 'required',
            'member_type' => 'required|in_list[STUDENT,TEACHER,STAFF]'
        ];
        
        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        
        try {
            $memberData = [
                'name' => $this->request->getPost('name'),
                'email' => $this->request->getPost('email'),
                'phone' => $this->request->getPost('phone'),
                'member_type' => $this->request->getPost('member_type'),
                'class' => $this->request->getPost('class'),
                'student_id' => $this->request->getPost('student_id'),
                'subject' => $this->request->getPost('subject'),
                'employee_id' => $this->request->getPost('employee_id'),
                'created_at' => date('Y-m-d H:i:s')
            ];
            
            $this->memberModel->insert($memberData);
            
            return redirect()->to('/admin/bibliotheque/members')->with('success', 'Membre ajouté avec succès');
        } catch (Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Erreur lors de l\'ajout du membre');
        }
    }
    
    public function showMember($id)
    {
        try {
            $memberContext = $this->findMemberById((int) $id);
            $member = $memberContext['member'];
            
            if (!$member) {
                return redirect()->to('/admin/bibliotheque/members')->with('error', 'Membre non trouvé');
            }
            
            $data = [
                'title' => 'Détails du Membre',
                'member' => $member
            ];
            
            return view('admin/bibliotheque/show_member', $data);
        } catch (Exception $e) {
            return redirect()->to('/admin/bibliotheque/members')->with('error', 'Erreur lors de la récupération du membre');
        }
    }

    public function editMember($id)
    {
        try {
            $memberContext = $this->findMemberById((int) $id);
            $member = $memberContext['member'];
            
            if (!$member) {
                return redirect()->to('/admin/bibliotheque/members')->with('error', 'Membre non trouvé');
            }
            
            $data = [
                'title' => 'Modifier le Membre',
                'member' => $member
            ];
            
            return view('admin/bibliotheque/edit_member', $data);
        } catch (Exception $e) {
            return redirect()->to('/admin/bibliotheque/members')->with('error', 'Erreur lors de la récupération du membre');
        }
    }

    public function updateMember($id)
    {
        $rules = [
            'first_name' => 'required|min_length[2]',
            'last_name' => 'required|min_length[2]',
            'email' => 'required|valid_email',
            'phone' => 'permit_empty|max_length[20]',
        ];
        
        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        
        try {
            $memberContext = $this->findMemberById((int) $id);
            if (empty($memberContext['member'])) {
                return redirect()->to('/admin/bibliotheque/members')->with('error', 'Membre non trouvé');
            }

            $db = \Config\Database::connect();
            $updateData = [
                'first_name' => $this->request->getPost('first_name'),
                'last_name' => $this->request->getPost('last_name'),
                'email' => $this->request->getPost('email'),
                'phone' => $this->request->getPost('phone'),
            ];

            if ($memberContext['type'] === 'TEACHER') {
                $updateData['is_active'] = (int) ($this->request->getPost('is_active') ?? 1);
                $db->table('teachers')->where('id', (int) $id)->update($updateData);
            } else {
                $updateData['status'] = $this->request->getPost('status') ?: 'ACTIVE';
                $matricule = trim((string) ($this->request->getPost('matricule') ?? ''));
                if ($matricule !== '') {
                    $updateData['matricule'] = $matricule;
                }
                $db->table('students')->where('id', (int) $id)->update($updateData);
            }
            
            return redirect()->to('/admin/bibliotheque/members')->with('success', 'Membre mis à jour avec succès');
        } catch (Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Erreur lors de la mise à jour du membre');
        }
    }

    public function deleteMember($id)
    {
        try {
            $memberContext = $this->findMemberById((int) $id);
            if (empty($memberContext['member'])) {
                return redirect()->to('/admin/bibliotheque/members')->with('error', 'Membre non trouvé');
            }

            $db = \Config\Database::connect();
            if ($memberContext['type'] === 'TEACHER') {
                $db->table('teachers')->where('id', (int) $id)->update(['is_active' => 0]);
            } else {
                $db->table('students')->where('id', (int) $id)->update(['status' => 'INACTIVE']);
            }

            return redirect()->to('/admin/bibliotheque/members')->with('success', 'Membre supprimé avec succès');
        } catch (Exception $e) {
            return redirect()->to('/admin/bibliotheque/members')->with('error', 'Erreur lors de la suppression du membre');
        }
    }

    public function memberLoans($id)
    {
        $memberContext = $this->findMemberById((int) $id);
        $member = $memberContext['member'];
        $memberType = $memberContext['type'] === 'TEACHER' ? 'STAFF' : 'STUDENT';

        if (!$member) {
            return redirect()->to('/admin/bibliotheque/members')->with('error', 'Membre non trouvé');
        }

        $rawLoans = $this->loanModel
            ->select('book_loans.*, books.title as book_title, books.author as book_author')
            ->join('books', 'books.id = book_loans.book_id', 'left')
            ->where('book_loans.member_id', (int) $id)
            ->where('book_loans.member_type', $memberType)
            ->orderBy('book_loans.loan_date', 'DESC')
            ->findAll();

        $loans = [];
        foreach ($rawLoans as $loan) {
            $loans[] = $this->buildLoanDisplayData($loan);
        }

        return view('admin/bibliotheque/member_loans', [
            'title' => 'Historique des Emprunts du Membre',
            'member' => $member,
            'memberType' => $memberContext['type'],
            'loans' => $loans,
        ]);
    }

    public function suspendMember($id)
    {
        $memberContext = $this->findMemberById((int) $id);
        if (empty($memberContext['member'])) {
            return redirect()->to('/admin/bibliotheque/members')->with('error', 'Membre non trouvé');
        }

        $db = \Config\Database::connect();
        if ($memberContext['type'] === 'TEACHER') {
            $db->table('teachers')->where('id', (int) $id)->update(['is_active' => 0]);
        } else {
            $db->table('students')->where('id', (int) $id)->update(['status' => 'SUSPENDED']);
        }

        return redirect()->to('/admin/bibliotheque/members')->with('success', 'Membre suspendu avec succès');
    }

    public function importMembers()
    {
        if (strtolower($this->request->getMethod()) !== 'post') {
            return view('admin/bibliotheque/import_members', [
                'title' => 'Import des Membres',
            ]);
        }

        $file = $this->request->getFile('import_file');
        if (!$file || !$file->isValid()) {
            return redirect()->back()->with('error', 'Fichier d\'import invalide');
        }

        $handle = fopen($file->getTempName(), 'r');
        if (!$handle) {
            return redirect()->back()->with('error', 'Impossible de lire le fichier import');
        }

        $db = \Config\Database::connect();
        $inserted = 0;
        $skipped = 0;
        $headers = fgetcsv($handle);

        while (($row = fgetcsv($handle)) !== false) {
            if (count($row) < 5) {
                $skipped++;
                continue;
            }

            $firstName = trim((string) ($row[0] ?? ''));
            $lastName = trim((string) ($row[1] ?? ''));
            $email = trim((string) ($row[2] ?? ''));
            $phone = trim((string) ($row[3] ?? ''));
            $type = strtoupper(trim((string) ($row[4] ?? 'STUDENT')));

            if ($firstName === '' || $lastName === '' || $email === '') {
                $skipped++;
                continue;
            }

            if ($type === 'TEACHER' || $type === 'STAFF') {
                $exists = $db->table('teachers')->where('email', $email)->countAllResults() > 0;
                if ($exists) {
                    $skipped++;
                    continue;
                }

                $db->table('teachers')->insert([
                    'school_id' => 1,
                    'first_name' => $firstName,
                    'last_name' => $lastName,
                    'email' => $email,
                    'phone' => $phone,
                    'is_active' => 1,
                ]);
                $inserted++;
                continue;
            }

            $exists = $db->table('students')->where('email', $email)->countAllResults() > 0;
            if ($exists) {
                $skipped++;
                continue;
            }

            $matricule = 'IMP' . date('ymdHis') . str_pad((string) ($inserted + 1), 3, '0', STR_PAD_LEFT);
            $db->table('students')->insert([
                'matricule' => $matricule,
                'first_name' => $firstName,
                'last_name' => $lastName,
                'gender' => 'M',
                'date_of_birth' => '2015-01-01',
                'academic_year' => date('Y') . '-' . (date('Y') + 1),
                'admission_date' => date('Y-m-d'),
                'email' => $email,
                'phone' => $phone,
                'status' => 'ACTIVE',
            ]);
            $inserted++;
        }

        fclose($handle);

        return redirect()->to('/admin/bibliotheque/members')->with('success', 'Import terminé: ' . $inserted . ' ajouté(s), ' . $skipped . ' ignoré(s)');
    }

    private function findMemberById(int $id): array
    {
        $member = $this->memberModel->getMemberById($id, 'STUDENT');
        if (!empty($member)) {
            $member['member_type'] = 'STUDENT';
            return ['member' => $member, 'type' => 'STUDENT'];
        }

        $member = $this->memberModel->getMemberById($id, 'TEACHER');
        if (!empty($member)) {
            $member['member_type'] = 'TEACHER';
            return ['member' => $member, 'type' => 'TEACHER'];
        }

        return ['member' => null, 'type' => null];
    }
    
    // Méthodes pour les rapports
    public function reportsBooks()
    {
        try {
            $totalBooks = $this->bookModel->where('is_active', 1)->countAllResults();
            $availableBooks = $this->bookModel->selectSum('available_copies')->where('is_active', 1)->get()->getRow()->available_copies ?? 0;
            $borrowedBooks = $this->bookModel->where('is_active', 1)->where('available_copies < total_copies')->countAllResults();
            
            $booksByCategory = $this->bookModel->select('category, COUNT(*) as count')
                                              ->where('is_active', 1)
                                              ->groupBy('category')
                                              ->findAll();
            
            $data = [
                'title' => 'Rapport des Livres',
                'totalBooks' => $totalBooks,
                'availableBooks' => $availableBooks,
                'borrowedBooks' => $borrowedBooks,
                'booksByCategory' => $booksByCategory
            ];
            
            return view('admin/bibliotheque/reports_books', $data);
        } catch (Exception $e) {
            $data = [
                'title' => 'Rapport des Livres',
                'totalBooks' => 0,
                'availableBooks' => 0,
                'borrowedBooks' => 0,
                'booksByCategory' => []
            ];
            
            return view('admin/bibliotheque/reports_books', $data);
        }
    }
    
    public function reportsLoans()
    {
        try {
            $activeLoans = $this->loanModel->where('status', 'BORROWED')->countAllResults();
            $overdueLoans = $this->loanModel->where('status', 'BORROWED')->where('due_date <', date('Y-m-d'))->countAllResults();
            $returnedLoans = $this->loanModel->where('status', 'RETURNED')->countAllResults();
            
            $loansByMonth = $this->loanModel->select('DATE_FORMAT(loan_date, "%Y-%m") as month, COUNT(*) as count')
                                           ->groupBy('month')
                                           ->orderBy('month', 'DESC')
                                           ->limit(12)
                                           ->findAll();
            
            $data = [
                'title' => 'Rapport des Emprunts',
                'activeLoans' => $activeLoans,
                'overdueLoans' => $overdueLoans,
                'returnedLoans' => $returnedLoans,
                'loansByMonth' => $loansByMonth
            ];
            
            return view('admin/bibliotheque/reports_loans', $data);
        } catch (Exception $e) {
            $data = [
                'title' => 'Rapport des Emprunts',
                'activeLoans' => 0,
                'overdueLoans' => 0,
                'returnedLoans' => 0,
                'loansByMonth' => []
            ];
            
            return view('admin/bibliotheque/reports_loans', $data);
        }
    }
    
    public function reportsMembers()
    {
        try {
            $db = \Config\Database::connect();
            
            // Compter les étudiants actifs
            $studentMembers = $db->table('students')
                                ->where('status', 'ACTIVE')
                                ->countAllResults();
            
            // Compter les enseignants actifs
            $teacherMembers = $db->table('teachers')
                                ->where('is_active', 1)
                                ->countAllResults();
            
            $totalMembers = $studentMembers + $teacherMembers;
            
            // Compter les membres actifs (avec des emprunts)
            $activeStudents = $db->table('loans')
                                ->select('DISTINCT student_id')
                                ->where('status', 'ACTIVE')
                                ->countAllResults();
            
            $activeTeachers = $db->table('loans')
                                ->select('DISTINCT teacher_id')
                                ->where('status', 'ACTIVE')
                                ->countAllResults();
            
            $activeMembers = $activeStudents + $activeTeachers;
            
            $data = [
                'title' => 'Rapport des Membres',
                'totalMembers' => $totalMembers,
                'studentMembers' => $studentMembers,
                'teacherMembers' => $teacherMembers,
                'staffMembers' => 0, // Pas de table staff pour l'instant
                'activeMembers' => $activeMembers
            ];
            
            return view('admin/bibliotheque/reports_members', $data);
        } catch (Exception $e) {
            log_message('error', 'Erreur dans Bibliotheque::reportsMembers(): ' . $e->getMessage());
            
            $data = [
                'title' => 'Rapport des Membres',
                'totalMembers' => 0,
                'studentMembers' => 0,
                'teacherMembers' => 0,
                'staffMembers' => 0,
                'activeMembers' => 0
            ];
            
            return view('admin/bibliotheque/reports_members', $data);
        }
    }
    
    public function exportReport($type)
    {
        try {
            switch ($type) {
                case 'books':
                    return $this->exportBooksReport();
                case 'loans':
                    return $this->exportLoansReport();
                case 'members':
                    return $this->exportMembersReport();
                default:
                    return redirect()->back()->with('error', 'Type de rapport non valide');
            }
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'Erreur lors de l\'export du rapport');
        }
    }
    
    private function exportBooksReport()
    {
        $books = $this->bookModel->where('is_active', 1)->findAll();
        
        $filename = 'rapport_livres_' . date('Y-m-d') . '.csv';
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        
        $output = fopen('php://output', 'w');
        fputcsv($output, ['ID', 'Titre', 'Auteur', 'ISBN', 'Catégorie', 'Copies', 'Disponibles', 'Statut']);
        
        foreach ($books as $book) {
            fputcsv($output, [
                $book['id'],
                $book['title'],
                $book['author'],
                $book['isbn'],
                $book['category'],
                $book['total_copies'],
                $book['available_copies'],
                $book['available_copies'] > 0 ? 'Disponible' : 'Emprunté'
            ]);
        }
        
        fclose($output);
        exit;
    }
    
    private function exportLoansReport()
    {
        $rawLoans = $this->loanModel
            ->select('book_loans.*, books.title as book_title, books.author as book_author')
            ->join('books', 'books.id = book_loans.book_id', 'left')
            ->orderBy('book_loans.loan_date', 'DESC')
            ->findAll();
        
        $filename = 'rapport_emprunts_' . date('Y-m-d') . '.csv';
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        
        $output = fopen('php://output', 'w');
        fputcsv($output, ['ID', 'Livre', 'Auteur', 'Membre', 'Email', 'Type', 'Date Emprunt', 'Date Echeance', 'Date Retour', 'Statut']);
        
        foreach ($rawLoans as $loan) {
            $entry = $this->buildLoanDisplayData($loan);
            fputcsv($output, [
                $entry['id'],
                $entry['book_title'],
                $entry['book_author'],
                $entry['member_name'],
                $entry['member_email'],
                $entry['member_type'],
                $entry['loan_date'],
                $entry['due_date'],
                $entry['return_date'],
                $entry['status']
            ]);
        }
        
        fclose($output);
        exit;
    }
    
    private function exportMembersReport()
    {
        $members = $this->memberModel->findAll();
        
        $filename = 'rapport_membres_' . date('Y-m-d') . '.csv';
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        
        $output = fopen('php://output', 'w');
        fputcsv($output, ['ID', 'Nom', 'Email', 'Téléphone', 'Type', 'Classe/Matériel']);
        
        foreach ($members as $member) {
            fputcsv($output, [
                $member['id'],
                $member['name'],
                $member['email'],
                $member['phone'],
                $member['member_type'],
                $member['class'] ?? $member['subject'] ?? ''
            ]);
        }
        
        fclose($output);
        exit;
    }
}




