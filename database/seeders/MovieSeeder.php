<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Movie;

class MovieSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $movies = [
            [
                'title' => 'The Shawshank Redemption',
                'poster' => 'https://picsum.photos/300/450?random=1',
                'year' => 1994,
                'rating' => 9.3,
                'description' => 'Two imprisoned men bond over a number of years, finding solace and eventual redemption through acts of common decency.',
                'is_favorite' => false,
            ],
            [
                'title' => 'The Godfather',
                'poster' => 'https://picsum.photos/300/450?random=2',
                'year' => 1972,
                'rating' => 9.2,
                'description' => 'The aging patriarch of an organized crime dynasty transfers control of his clandestine empire to his reluctant son.',
                'is_favorite' => false,
            ],
            [
                'title' => 'The Dark Knight',
                'poster' => 'https://picsum.photos/300/450?random=3',
                'year' => 2008,
                'rating' => 9.0,
                'description' => 'When the menace known as the Joker emerges, Batman must accept one of the greatest psychological and physical tests of his ability to fight injustice.',
                'is_favorite' => false,
            ],
            [
                'title' => 'Pulp Fiction',
                'poster' => 'https://picsum.photos/300/450?random=4',
                'year' => 1994,
                'rating' => 8.9,
                'description' => 'The lives of two mob hitmen, a boxer, a gangster and his wife intertwine in four tales of violence and redemption.',
                'is_favorite' => false,
            ],
            [
                'title' => 'The Good, the Bad and the Ugly',
                'poster' => 'https://picsum.photos/300/450?random=5',
                'year' => 1966,
                'rating' => 8.8,
                'description' => 'A bounty hunting scam joins two men in an uneasy alliance against a third in a race to find a fortune in gold buried in a remote cemetery.',
                'is_favorite' => false,
            ],
            [
                'title' => 'Forrest Gump',
                'poster' => 'https://picsum.photos/300/450?random=6',
                'year' => 1994,
                'rating' => 8.8,
                'description' => 'The presidencies of Kennedy and Johnson, the Vietnam War, the Watergate scandal and other historical events unfold from the perspective of an Alabama man with an IQ of 75.',
                'is_favorite' => false,
            ],
            [
                'title' => 'Inception',
                'poster' => 'https://picsum.photos/300/450?random=7',
                'year' => 2010,
                'rating' => 8.8,
                'description' => 'A thief who steals corporate secrets through the use of dream-sharing technology is given the inverse task of planting an idea into the mind of a C.E.O.',
                'is_favorite' => false,
            ],
            [
                'title' => 'The Matrix',
                'poster' => 'https://picsum.photos/300/450?random=8',
                'year' => 1999,
                'rating' => 8.7,
                'description' => 'A computer hacker learns from mysterious rebels about the true nature of his reality and his role in the war against its controllers.',
                'is_favorite' => false,
            ],
            [
                'title' => 'Goodfellas',
                'poster' => 'https://picsum.photos/300/450?random=9',
                'year' => 1990,
                'rating' => 8.7,
                'description' => 'The story of Henry Hill and his life in the mob, covering his relationship with his wife Karen and his mob partners.',
                'is_favorite' => false,
            ],
            [
                'title' => 'Star Wars: Episode V - The Empire Strikes Back',
                'poster' => 'https://picsum.photos/300/450?random=10',
                'year' => 1980,
                'rating' => 8.7,
                'description' => 'After the Rebels are brutally overpowered by the Empire on the ice planet Hoth, Luke Skywalker begins Jedi training with Yoda.',
                'is_favorite' => false,
            ],
            [
                'title' => 'The Lord of the Rings: The Fellowship of the Ring',
                'poster' => 'https://picsum.photos/300/450?random=11',
                'year' => 2001,
                'rating' => 8.9,
                'description' => 'A meek Hobbit from the Shire and eight companions set out on a journey to destroy the powerful One Ring and save Middle-earth.',
                'is_favorite' => false,
            ],
            [
                'title' => 'The Lord of the Rings: The Two Towers',
                'poster' => 'https://picsum.photos/300/450?random=12',
                'year' => 2002,
                'rating' => 8.8,
                'description' => 'While Frodo and Sam edge closer to Mordor with the help of the shifty Gollum, the divided fellowship prepares for a great battle.',
                'is_favorite' => false,
            ],
            [
                'title' => 'The Lord of the Rings: The Return of the King',
                'poster' => 'https://picsum.photos/300/450?random=13',
                'year' => 2003,
                'rating' => 9.0,
                'description' => 'Gandalf and Aragorn lead the World of Men against Sauron\'s army to draw his gaze from Frodo and Sam as they approach Mount Doom.',
                'is_favorite' => false,
            ],
            [
                'title' => 'Fight Club',
                'poster' => 'https://picsum.photos/300/450?random=14',
                'year' => 1999,
                'rating' => 8.8,
                'description' => 'An insomniac office worker and a devil-may-care soap maker form an underground fight club that evolves into much more.',
                'is_favorite' => false,
            ],
            [
                'title' => 'Interstellar',
                'poster' => 'https://picsum.photos/300/450?random=15',
                'year' => 2014,
                'rating' => 8.6,
                'description' => 'A team of explorers travel through a wormhole in space in an attempt to ensure humanity\'s survival.',
                'is_favorite' => false,
            ],
            [
                'title' => 'The Silence of the Lambs',
                'poster' => 'https://picsum.photos/300/450?random=16',
                'year' => 1991,
                'rating' => 8.6,
                'description' => 'A young F.B.I. cadet must receive the help of an incarcerated and manipulative cannibal killer to help catch another serial killer.',
                'is_favorite' => false,
            ],
            [
                'title' => 'Saving Private Ryan',
                'poster' => 'https://picsum.photos/300/450?random=17',
                'year' => 1998,
                'rating' => 8.6,
                'description' => 'Following the Normandy landings, a group of U.S. soldiers go behind enemy lines to retrieve a paratrooper whose brothers have been killed in action.',
                'is_favorite' => false,
            ],
            [
                'title' => 'The Green Mile',
                'poster' => 'https://picsum.photos/300/450?random=18',
                'year' => 1999,
                'rating' => 8.6,
                'description' => 'The lives of guards on Death Row are affected by one of their charges: a black man accused of child murder and rape, yet who has a mysterious gift.',
                'is_favorite' => false,
            ],
            [
                'title' => 'Gladiator',
                'poster' => 'https://picsum.photos/300/450?random=19',
                'year' => 2000,
                'rating' => 8.5,
                'description' => 'A former Roman General sets out to exact vengeance against the corrupt emperor who murdered his family and sent him into slavery.',
                'is_favorite' => false,
            ],
            [
                'title' => 'The Departed',
                'poster' => 'https://picsum.photos/300/450?random=20',
                'year' => 2006,
                'rating' => 8.5,
                'description' => 'An undercover cop and a mole in the police attempt to identify each other while infiltrating an Irish gang in South Boston.',
                'is_favorite' => false,
            ],
        ];

        foreach ($movies as $movie) {
            Movie::create($movie);
        }
    }
}