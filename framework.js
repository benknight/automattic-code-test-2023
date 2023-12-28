let tree = {};
const subscribed = [];

/**
 * Add a callback that is called every time the tree changes
 *
 * @param {Function} callback
 */
export function subscribe( callback ) {
	subscribed.push( callback );
}

/**
 * Call this every time the tree changes, so that it triggers
 * any UI changes needed
 *
 * @param {Object} newTree
 */
export function updateTree( newTree = null ) {
	if ( newTree !== null ) {
		tree = newTree;
	}
	subscribed.forEach( ( callback ) => callback( tree ) );
}

export function getTree() {
	return tree;
}

/**
 * Easier way for creating DOM elements
 *
 * @param {string} tagName
 * @param {Object} attributes
 * @param {...any} children
 */
export function dom( tagName, attributes = {}, ...children ) {
	const element = document.createElement( tagName );
	const events = [ 'click', 'change' ];
	for ( const attribute in attributes ) {
		if ( events.includes( attribute ) ) {
			element.addEventListener( attribute, attributes[ attribute ] );
		} else {
			element.setAttribute( attribute, attributes[ attribute ] );
		}
	}
	for ( const child of children ) {
		if ( child ) {
			element.appendChild( child );
		}
	}
	return element;
}

export const text = ( content ) => document.createTextNode( content );

export function insertTeam( team, root = tree ) {
	if ( root.id === team.parent_id ) {
		return {
			...root,
			children: [
				...root.children,
				{
					...team,
					// Using a simple time based ID for now.
					id: null,
				},
			],
		};
	}
	return {
		...root,
		children: root.children.map(
			( childTree ) =>
				insertTeam( team, childTree )
		),
	};
}

export function deleteTeam( teamId, root = tree ) {
	return {
		...root,
		children: root.children
			.filter( ( childTree ) => childTree.id !== teamId )
			.map( ( childTree ) => deleteTeam( teamId, childTree ) ),
	};
}
